<?php
session_start();
// Logic kiểm tra đăng nhập giữ nguyên
if (!isset($_SESSION['user'])) {
    header("Location: DangNhap.php");
    exit;
}
$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .hero-section {
            background: linear-gradient(135deg, #ff9f43 0%, #ff6b6b 100%);
            color: white;
            padding: 3rem 0;
            border-radius: 0 0 30px 30px;
            margin-bottom: 3rem;
            box-shadow: 0 10px 20px rgba(255, 107, 107, 0.2);
        }
        .action-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="#"><i class="fas fa-carrot me-2"></i>FoodManager</a>
            <div class="d-flex align-items-center">
                <span class="me-3 text-muted">Hi, <b><?= htmlspecialchars($username) ?></b></span>
                <a href="DangNhap.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt"></i> Thoát</a>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Hôm nay ăn gì?</h1>
            <p class="lead">Quản lý chi tiêu, gợi ý món ăn thông minh và tiết kiệm.</p>
        </div>
    </header>

    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <a href="Suggest.php" class="text-decoration-none">
                    <div class="card action-card h-100 p-4 text-center">
                        <div class="card-body">
                            <div class="icon-box bg-warning bg-opacity-10 text-warning mx-auto">
                                <i class="fas fa-magic fa-2x"></i>
                            </div>
                            <h4 class="card-title text-dark">Gợi ý món ăn</h4>
                            <p class="card-text text-muted">Không biết ăn gì? Nhập ngân sách để hệ thống chọn giúp bạn.</p>
                            <button class="btn btn-warning text-white rounded-pill px-4">Khám phá ngay</button>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
    <a href="ThongKe.php" class="text-decoration-none">
        <div class="card action-card h-100 p-4 text-center">
            <div class="card-body">
                <div class="icon-box bg-primary bg-opacity-10 text-primary mx-auto">
                    <i class="fas fa-chart-pie fa-2x"></i>
                </div>
                <h4 class="card-title text-dark">Biểu đồ chi tiêu</h4>
                <p class="card-text text-muted">Xem xu hướng ví tiền của bạn.</p>
                <button class="btn btn-primary rounded-pill px-4">Xem biểu đồ</button>
            </div>
        </div>
    </a>
</div>

<div class="col-md-6 mb-4">
    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; padding: 20px;">
        <div class="card-body text-center">
            
            <div style="font-size: 40px; margin-bottom: 15px;">
                👨‍🍳
            </div>
            
            <h5 class="card-title fw-bold">Góc Bếp & Công Thức</h5>
            <p class="card-text text-muted">
                Lưu giữ bí kíp nấu ăn và khám phá các món ngon.
            </p>
            
            <div class="d-grid gap-2">
                <a href="recipes.php" class="btn btn-outline-danger rounded-pill fw-bold">
                    📖 Xem thực đơn đã lưu
                </a>
                
                <a href="post_recipe.php" class="btn btn-danger text-white rounded-pill fw-bold">
                    + Thêm món mới
                </a>
            </div>

        </div>
    </div>
</div>

<div class="col-md-6 mb-4"> <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; padding: 20px;">
        <div class="card-body text-center">
            
            <div style="font-size: 40px; margin-bottom: 15px;">
                👨‍🍳
            </div>
            
            <h5 class="card-title fw-bold">Đăng công thức</h5>
            <p class="card-text text-muted">
                Chia sẻ và lưu lại những công thức nấu ăn độc đáo của bạn.
            </p>
            
            <a href="post_recipe.php" class="btn btn-danger text-white rounded-pill px-4 py-2">
                Thêm món mới
            </a>
        </div>
    </div>
</div>

            <div class="col-md-5">
                <a href="LichSu.php" class="text-decoration-none">
                    <div class="card action-card h-100 p-4 text-center">
                        <div class="card-body">
                            <div class="icon-box bg-success bg-opacity-10 text-success mx-auto">
                                <i class="fas fa-history fa-2x"></i>
                            </div>
                            <h4 class="card-title text-dark">Lịch sử chi tiêu</h4>
                            <p class="card-text text-muted">Xem lại danh sách các món đã ăn và tổng tiền đã chi.</p>
                            <button class="btn btn-success rounded-pill px-4">Xem nhật ký</button>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>