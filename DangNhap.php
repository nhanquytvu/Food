<?php
include 'db.php';
session_start();

// Logic giữ nguyên từ code cũ
if (isset($_POST['dangnhap'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        $_SESSION['user_id'] = $user['id'];
        header("Location: Home.php");
        exit;
    } else {
        $error = "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Food Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .btn-custom {
            background: #ff6b6b;
            border: none;
            padding: 10px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: #ee5253;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="col-md-4 mx-auto glass-card p-5 shadow-lg">
        <div class="text-center mb-4">
            <i class="fas fa-utensils fa-3x text-danger mb-2"></i>
            <h3 class="fw-bold">Đăng Nhập</h3>
            <small class="text-muted">Quản lý chi tiêu ăn uống thông minh</small>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger border-0 shadow-sm"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-floating mb-3">
                <input class="form-control rounded-pill" name="username" id="uName" placeholder="Tên đăng nhập" required>
                <label for="uName"><i class="fas fa-user me-2"></i>Tên đăng nhập</label>
            </div>
            <div class="form-floating mb-4">
                <input class="form-control rounded-pill" name="password" type="password" id="pWord" placeholder="Mật khẩu" required>
                <label for="pWord"><i class="fas fa-lock me-2"></i>Mật khẩu</label>
            </div>
            <button class="btn btn-primary btn-custom w-100 rounded-pill mb-3" name="dangnhap">
                ĐĂNG NHẬP NGAY
            </button>
            <p class="text-center">Chưa có tài khoản? <a href="DangKy.php" class="text-decoration-none fw-bold text-danger">Đăng ký</a></p>
        </form>
    </div>
</div>
</body>
</html>