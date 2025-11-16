<?php
include 'db.php';// Vẫn nhớ cái tên huyền thoại này nha :))

// Kiểm tra xem có ID được gửi sang không
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Lấy thông tin món ăn theo ID
    $sql = "SELECT * FROM recipes WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    // Nếu không tìm thấy món nào (phòng hờ xoá rồi)
    if (!$row) {
        echo "Không tìm thấy món ăn này!";
        exit;
    }
} else {
    // Nếu không có ID thì đá về trang danh sách
    header("Location: recipes.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['title']; ?> - Chi Tiết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #fdfbf7;
            font-family: 'Nunito', sans-serif;
            color: #444;
        }
        .container-detail {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .detail-header {
            position: relative;
            height: 400px;
        }
        .detail-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .detail-content {
            padding: 40px;
        }
        .section-title {
            color: #ff6b6b;
            font-weight: 800;
            border-bottom: 2px solid #ffe5e5;
            padding-bottom: 10px;
            margin-bottom: 20px;
            margin-top: 30px;
        }
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.8);
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            backdrop-filter: blur(5px);
            transition: 0.3s;
        }
        .back-btn:hover {
            background: white;
            color: #ff6b6b;
        }
        .ingredient-list {
            background-color: #fff5f5;
            padding: 20px;
            border-radius: 15px;
            border-left: 5px solid #ff6b6b;
        }
    </style>
</head>
<body>

    <div class="container-detail">
        
        <div class="detail-header">
            <a href="recipes.php" class="back-btn">⬅ Quay lại danh sách</a>
            <img src="uploads/<?php echo $row['image']; ?>" class="detail-img" alt="<?php echo $row['title']; ?>">
        </div>

        <div class="detail-content">
            <h1 class="fw-bold mb-3 display-5 text-dark"><?php echo $row['title']; ?></h1>
            
            <p class="lead text-muted fst-italic">
                "<?php echo $row['description']; ?>"
            </p>

            <div class="row">
                <div class="col-md-5">
                    <h4 class="section-title">🛒 Nguyên liệu</h4>
                    <div class="ingredient-list">
                        <?php echo nl2br($row['ingredients']); ?>
                    </div>
                </div>

                <div class="col-md-7">
                    <h4 class="section-title">👨‍🍳 Cách thực hiện</h4>
                    <div style="line-height: 1.8; font-size: 1.1rem;">
                        <?php echo nl2br($row['instructions']); ?>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <hr>
                <p class="text-muted small">Được đăng vào ngày: <?php echo date("d/m/Y", strtotime($row['created_at'])); ?></p>
            </div>
        </div>
    </div>

</body>
</html>