<?php
session_start();
include 'db.php';

// Check đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: DangNhap.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Lấy dữ liệu cho biểu đồ (7 lần gợi ý gần nhất)
// Tính tổng tiền = Ngân sách * Số ngày
$query = "SELECT created_at, (budget * days) as total_money, days 
          FROM expenses 
          WHERE user_id = '$user_id' 
          ORDER BY created_at ASC LIMIT 10"; 

$result = $conn->query($query);

$labels = []; // Chứa ngày tháng
$data = [];   // Chứa tổng tiền
$total_all = 0; // Tổng tiền tích lũy

while($row = $result->fetch_assoc()) {
    // Format ngày tháng cho đẹp (vd: 14/11)
    $labels[] = date('d/m H:i', strtotime($row['created_at']));
    $data[] = $row['total_money'];
    $total_all += $row['total_money'];
}

// Chuyển mảng PHP sang JSON để Javascript đọc được
$labels_json = json_encode($labels);
$data_json = json_encode($data);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê chi tiêu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary"><i class="fas fa-chart-line me-2"></i>Biểu đồ tài chính</h3>
            <a href="Home.php" class="btn btn-outline-secondary rounded-pill"><i class="fas fa-arrow-left me-2"></i>Về trang chủ</a>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title opacity-75">Tổng chi tiêu ghi nhận</h5>
                            <h2 class="fw-bold mb-0"><?= number_format($total_all) ?> VNĐ</h2>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold text-muted mb-4">Xu hướng chi tiêu gần đây</h5>
            <canvas id="myChart" style="height: 400px;"></canvas>
        </div>
        
        <div class="text-center mt-4 text-muted">
            <small>* Biểu đồ hiển thị chi phí dự kiến của 10 lần gợi ý gần nhất.</small>
        </div>
    </div>

    <script>
        // Cấu hình biểu đồ
        const ctx = document.getElementById('myChart').getContext('2d');
        
        // Tạo màu gradient cho đẹp
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(54, 162, 235, 0.5)'); // Xanh đậm ở trên
        gradient.addColorStop(1, 'rgba(54, 162, 235, 0.0)'); // Mờ dần ở dưới

        new Chart(ctx, {
            type: 'line', // Dạng biểu đồ đường (line) hoặc cột (bar)
            data: {
                labels: <?= $labels_json ?>, // Ngày tháng từ PHP
                datasets: [{
                    label: 'Số tiền dự kiến (VNĐ)',
                    data: <?= $data_json ?>, // Số tiền từ PHP
                    borderColor: '#3498db',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2980b9',
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    fill: true, // Tô màu bên dưới đường
                    tension: 0.4 // Độ cong mềm mại của đường (0 là thẳng tuột)
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false // Ẩn chú thích cho gọn
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + ' đ'; // Format tiền tệ trục Y
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>