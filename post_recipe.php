<?php
include 'db.php'; 

$message = "";
// ... (Giữ nguyên phần xử lý PHP như cũ) ...
if (isset($_POST['submit_recipe'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $ingredients = $_POST['ingredients'];
    $instructions = $_POST['instructions'];
    
    $target_dir = "uploads/";
    // Kiểm tra nếu thư mục chưa tồn tại thì tạo mới
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $image_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO recipes (title, description, ingredients, instructions, image) 
                VALUES ('$title', '$description', '$ingredients', '$instructions', '$image_name')";
        
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>✅ Đã đăng món ngon thành công!</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Lỗi: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>⚠️ Lỗi upload ảnh.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Công Thức - Bếp Của Tui</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- PHẦN GIAO DIỆN TÙY CHỈNH (CUSTOM CSS) --- */
        body {
            background-color: #fdfbf7; /* Màu kem nhẹ nhàng */
            font-family: 'Nunito', sans-serif;
            color: #4a4a4a;
        }

        .main-container {
            max-width: 800px;
            margin: 50px auto;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            background: #ffffff;
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 99%, #fecfef 100%);
            padding: 30px;
            text-align: center;
            color: #d63384;
        }

        .card-header-custom h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .form-label {
            font-weight: 600;
            color: #6c757d;
            margin-top: 10px;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #eee;
            padding: 12px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #ff9a9e;
            box-shadow: 0 0 0 0.2rem rgba(255, 154, 158, 0.25);
        }

        .btn-submit {
            background-color: #ff6b6b;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: bold;
            color: white;
            transition: transform 0.2s;
            margin-top: 20px;
        }

        .btn-submit:hover {
            background-color: #ff5252;
            transform: scale(1.03);
        }

        .preview-image {
            text-align: center;
            margin-top: 10px;
            display: none;
        }
        
        .preview-image img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
            border: 2px dashed #ddd;
        }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="card card-custom">
          <div class="card-header-custom">
    <h2>📝 Chia Sẻ Công Thức Mới</h2>
    <p class="mb-0 text-muted" style="font-size: 0.9rem;">Hãy lan tỏa hương vị món ngon của bạn</p>
    
    <a href="recipes.php" class="btn btn-sm btn-light text-danger mt-3 rounded-pill fw-bold">
        👀 Xem danh sách món ăn
    </a>
</div>
            
            <div class="card-body p-4">
                <?php echo $message; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label class="form-label">Tên món ăn</label>
                        <input type="text" name="title" class="form-control" required placeholder="VD: Cơm chiên dương châu">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả ngắn (giới thiệu)</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Món này ăn vào mùa mưa là hết sảy..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">🛒 Nguyên liệu cần chuẩn bị</label>
                            <textarea name="ingredients" class="form-control" rows="6" required placeholder="- 2 quả trứng&#10;- 1 tô cơm nguội&#10;- Hành lá..."></textarea>
                            <small class="text-muted">Xuống dòng cho mỗi nguyên liệu nhé</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">🍳 Các bước thực hiện</label>
                            <textarea name="instructions" class="form-control" rows="6" required placeholder="Bước 1: Đánh trứng...&#10;Bước 2: Phi hành tỏi..."></textarea>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">📸 Ảnh món ăn (đẹp đẹp nha)</label>
                        <input type="file" name="image" class="form-control" id="imgInput" required>
                        <div class="preview-image" id="previewArea">
                            <img id="imgPreview" src="#" alt="Ảnh xem trước">
                        </div>
                    </div>

                    <button type="submit" name="submit_recipe" class="btn btn-submit w-100">
                        Đăng Bài Ngay 🚀
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const imgInput = document.getElementById('imgInput');
        const previewArea = document.getElementById('previewArea');
        const imgPreview = document.getElementById('imgPreview');

        imgInput.onchange = evt => {
            const [file] = imgInput.files;
            if (file) {
                imgPreview.src = URL.createObjectURL(file);
                previewArea.style.display = "block";
            }
        }
    </script>

</body>
</html>