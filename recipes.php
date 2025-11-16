<?php
include 'db.php'; // Nhớ là dp.php nha

// Lấy tất cả công thức từ CSDL, bài mới nhất lên đầu
$sql = "SELECT * FROM recipes ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Góc Ẩm Thực - FoodManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #fdfbf7;
            font-family: 'Nunito', sans-serif;
        }
        .hero-section {
            background: linear-gradient(135deg, #ff9966 0%, #ff5e62 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
            margin-bottom: 40px;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }
        .recipe-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            background: white;
            height: 100%; /* Để các thẻ bằng nhau */
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .recipe-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .card-body {
            padding: 20px;
        }
        .btn-view {
            background-color: #ff6b6b;
            color: white;
            border-radius: 20px;
            padding: 8px 20px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }
        .btn-view:hover {
            background-color: #ff4757;
            color: white;
        }
    </style>
</head>
<body>

    <div class="hero-section">
        <div class="container">
            <h1 class="fw-bold display-5">Góc Bếp Của Tui 👨‍🍳</h1>
            <p class="lead">Khám phá những công thức nấu ăn tuyệt đỉnh</p>
            <a href="post_recipe.php" class="btn btn-light text-danger fw-bold rounded-pill mt-3 px-4">
                + Đăng món mới
            </a>
            <a href="Home.php" class="btn btn-outline-light rounded-pill mt-3 px-4 ms-2">
                Quay về Trang chủ
            </a>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    
                    <div class="col-md-4 mb-4">
                        <div class="recipe-card shadow-sm">
                            <img src="uploads/<?php echo $row['image']; ?>" class="recipe-img" alt="Món ăn">
                            
                            <div class="card-body">
                                <h5 class="fw-bold text-dark"><?php echo $row['title']; ?></h5>
                                
                                <p class="text-muted small">
                                    <?php echo substr($row['description'], 0, 100) . '...'; ?>
                                </p>
                                
                                <a href="recipe_detail.php?id=<?php echo $row['id']; ?>" class="btn-view small">Xem cách làm 👉</a>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <h3>Chưa có công thức nào cả 😢</h3>
                    <p>Hãy là người đầu tiên chia sẻ món ngon nhé!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>