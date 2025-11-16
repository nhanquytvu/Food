<?php
session_start();
include 'db.php';

// Logic kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: DangNhap.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Fix lỗi hiển thị mặc định cho biến
$suggest_text = "";
$budget = 0;
$days = 1;
$type = 'nau';
$has_result = false; // Cờ kiểm tra xem có kết quả chưa

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $budget = isset($_POST['budget']) ? $_POST['budget'] : 0;
    $days = isset($_POST['days']) ? $_POST['days'] : 1;
    $type = isset($_POST['type']) ? $_POST['type'] : 'nau';

    // Logic xử lý gợi ý (giữ nguyên logic cũ)
    $total_budget = $budget * $days;
    $stmt = $conn->prepare("SELECT name, price FROM foods WHERE type = ? AND price <= ?");
    $stmt->bind_param("sd", $type, $budget);
    $stmt->execute();
    $result = $stmt->get_result();

    $suggestions = [];
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = $row;
    }

    if (empty($suggestions)) {
        $suggest_text = "<div class='alert alert-warning'>😢 Không tìm thấy món nào dưới " . number_format($budget) . "đ. Hãy thử tăng ngân sách nhé!</div>";
    } else {
        $has_result = true;
        shuffle($suggestions);
        $selected = array_slice($suggestions, 0, min(count($suggestions), $days * 3));
        
        // Lưu vào DB
        $db_text_save = "Gợi ý món ăn cho $days ngày (" . ($type == 'nau' ? 'Tự nấu' : 'Ăn tiệm') . "):\n";
        foreach ($selected as $food) {
            $db_text_save .= "- " . $food['name'] . " (" . number_format($food['price']) . "đ)\n";
        }

        $stmt2 = $conn->prepare("INSERT INTO expenses (user_id, budget, days, suggestion) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iids", $user_id, $budget, $days, $db_text_save);
        $stmt2->execute();

        // Tạo HTML hiển thị đẹp (thay vì text thô)
        $suggest_text = '<div class="list-group shadow-sm">';
        $i = 1;
        foreach ($selected as $food) {
            $day_num = ceil($i / 3); // Giả sử 3 bữa 1 ngày
            $suggest_text .= '
            <div class="list-group-item d-flex justify-content-between align-items-center p-3 border-0 border-bottom">
                <div>
                    <span class="badge bg-secondary me-2">Ngày '.$day_num.'</span>
                    <h6 class="d-inline mb-0">'.$food['name'].'</h6>
                </div>
                <span class="fw-bold text-success">'.number_format($food['price']).' đ</span>
            </div>';
            $i++;
        }
        $suggest_text .= '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Gợi ý món ăn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <a href="Home.php" class="text-decoration-none text-muted mb-3 d-inline-block"><i class="fas fa-arrow-left"></i> Quay lại Trang chủ</a>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 text-primary"><i class="fas fa-sliders-h me-2"></i>Thiết lập</h4>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ngân sách (VNĐ/ngày)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-wallet text-success"></i></span>
                                    <input type="number" name="budget" class="form-control" value="<?= $budget > 0 ? $budget : '' ?>" placeholder="VD: 50000" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Số ngày muốn gợi ý</label>
                                <input type="number" name="days" class="form-control" value="<?= $days ?>" min="1" max="30" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Hình thức</label>
                                <div class="d-flex gap-2">
                                    <input type="radio" class="btn-check" name="type" id="nau" value="nau" <?= $type == 'nau' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-warning flex-fill" for="nau"><i class="fas fa-utensils me-1"></i> Tự nấu</label>

                                    <input type="radio" class="btn-check" name="type" id="tiem" value="tiem" <?= $type == 'tiem' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-info flex-fill" for="tiem"><i class="fas fa-store me-1"></i> Ăn tiệm</label>
                                </div>
                            </div>

                            <button class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm">
                                <i class="fas fa-magic me-2"></i> Gợi ý ngay
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow rounded-4 h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h4 class="fw-bold text-success"><i class="fas fa-clipboard-list me-2"></i>Thực đơn gợi ý</h4>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <?php if (!$has_result): ?>
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-utensils fa-4x mb-3 opacity-25"></i>
                                <p>Nhập thông tin bên trái để nhận thực đơn...</p>
                            </div>
                        <?php else: ?>
                           <?= $suggest_text ?>
                           <div class="mt-3 text-end">
                               <a href="LichSu.php" class="btn btn-outline-secondary btn-sm">Xem lịch sử <i class="fas fa-arrow-right"></i></a>
                           </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>