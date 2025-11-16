<?php
session_start();
include 'db.php';

// Logic kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: DangNhap.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM expenses WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử chi tiêu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary"><i class="fas fa-history me-2"></i>Nhật ký ăn uống</h3>
            <a href="Home.php" class="btn btn-outline-secondary rounded-pill"><i class="fas fa-arrow-left me-2"></i>Về trang chủ</a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 ps-4">Thời gian</th>
                            <th class="py-3">Ngân sách</th>
                            <th class="py-3 text-center">Số ngày</th>
                            <th class="py-3">Thực đơn gợi ý</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4 text-muted">
                                <i class="far fa-clock me-2"></i><?= date("d/m/Y H:i", strtotime($row['created_at'])) ?>
                            </td>
                            <td>
                                <span class="fw-bold text-success"><?= number_format($row['budget']) ?> đ</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark rounded-pill px-3"><?= $row['days'] ?> ngày</span>
                            </td>
                            <td class="py-3">
                                <div class="p-2 bg-light rounded border" style="font-size: 0.9rem; max-height: 100px; overflow-y: auto;">
                                    <?= nl2br(htmlspecialchars($row['suggestion'])) ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if($result->num_rows == 0): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                                    <p>Chưa có lịch sử nào. Hãy thử tạo gợi ý mới!</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>