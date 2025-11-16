<?php
include 'db.php';
session_start();

// Logic giữ nguyên từ code cũ
if (isset($_POST['dangky'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        $error = "Mật khẩu nhập lại không khớp!";
    } else {
        $check = $conn->prepare("SELECT * FROM users WHERE username=?");
        $check->bind_param("s", $username);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Tên đăng nhập đã tồn tại!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            $stmt->execute();
            
            $new_user_id = $stmt->insert_id;
            $_SESSION['user_id'] = $new_user_id;
            
            $_SESSION['user'] = $username;
            header("Location: Home.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - Food Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1498837167922-ddd27525d352?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .btn-custom {
            background: #2ecc71;
            border: none;
            padding: 10px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: #27ae60;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="col-md-5 mx-auto glass-card p-5 shadow-lg">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-success"><i class="fas fa-user-plus me-2"></i>Tạo tài khoản</h3>
            <small class="text-muted">Tham gia ngay để quản lý bữa ăn</small>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger border-0 shadow-sm"><i class="fas fa-exclamation-triangle"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-floating mb-3">
                <input class="form-control rounded-pill" name="username" id="uName" placeholder="Tên đăng nhập" required>
                <label for="uName"><i class="fas fa-user me-2"></i>Tên đăng nhập</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control rounded-pill" name="email" type="email" id="uEmail" placeholder="Email" required>
                <label for="uEmail"><i class="fas fa-envelope me-2"></i>Email</label>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input class="form-control rounded-pill" name="password" type="password" id="pass" placeholder="Mật khẩu" required>
                        <label for="pass">Mật khẩu</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating mb-4">
                        <input class="form-control rounded-pill" name="confirm" type="password" id="repass" placeholder="Nhập lại" required>
                        <label for="repass">Nhập lại</label>
                    </div>
                </div>
            </div>
            
            <button class="btn btn-primary btn-custom w-100 rounded-pill mb-3" name="dangky">
                ĐĂNG KÝ NGAY
            </button>
            <p class="text-center">Đã có tài khoản? <a href="DangNhap.php" class="text-decoration-none fw-bold text-success">Đăng nhập</a></p>
        </form>
    </div>
</div>
</body>
</html>