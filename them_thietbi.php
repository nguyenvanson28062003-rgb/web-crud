<?php
include 'ket_noi.php';
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

// Lấy danh sách phòng để hiển thị dropdown
$rooms = [];
// Sửa: chọn từ bảng đúng là phong_may (nhiều file khác của bạn dùng phong_may cho phòng)
$result = $conn->query("SELECT ma_phong, ten_phong FROM phong_may");

if (!$result) {
    die("Lỗi truy vấn lấy phòng: " . $conn->error);
}

while ($row = $result->fetch_assoc()) {
    $rooms[] = $row;
}

// Nếu người dùng submit và form lỗi rồi redirect về trang này, giữ lại giá trị đã chọn
$selected_room = $_POST['ma_phong'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu gửi lên, trim và đảm bảo an toàn
    $ma_thietbi   = trim($_POST['ma_thietbi'] ?? '');
    $ten_thietbi  = trim($_POST['ten_thietbi'] ?? '');
    $loai_thietbi = trim($_POST['loai_thietbi'] ?? '');
    $ngay_cap     = $_POST['ngay_cap'] ?? null;
    $tinh_trang   = trim($_POST['tinh_trang'] ?? '');
    $gia_tien     = isset($_POST['gia_tien']) ? (int)$_POST['gia_tien'] : 0;
    $ma_phong     = trim($_POST['ma_phong'] ?? '');

    // Validate dữ liệu bắt buộc
    if ($ma_thietbi === '' || $ten_thietbi === '') {
        $_SESSION['flash'] = [
            'title' => 'Lỗi dữ liệu',
            'message' => 'Vui lòng nhập mã và tên thiết bị',
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }

    // Kiểm tra mã thiết bị đã tồn tại chưa
    $stmt_check = $conn->prepare("SELECT 1 FROM thiet_bi WHERE ma_thietbi = ?");
    $stmt_check->bind_param("s", $ma_thietbi);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $stmt_check->close();
        $_SESSION['flash'] = [
            'title' => 'Mã thiết bị đã tồn tại',
            'message' => 'Vui lòng sử dụng mã khác',
            'color1' => '#ff4e50',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }
    $stmt_check->close();

    // Nếu chọn phòng, kiểm tra phòng có tồn tại không (phòng có thể để trống)
    if ($ma_phong !== '') {
        $stmt_room = $conn->prepare("SELECT 1 FROM phong_may WHERE ma_phong = ?");
        $stmt_room->bind_param("s", $ma_phong);
        $stmt_room->execute();
        $stmt_room->store_result();
        if ($stmt_room->num_rows == 0) {
            $stmt_room->close();
            $_SESSION['flash'] = [
                'title' => 'Lỗi dữ liệu',
                'message' => 'Phòng bạn chọn không tồn tại',
                'color1' => '#e74c3c',
                'color2' => '#c0392b',
                'link' => 'javascript:history.back()'
            ];
            header('Location: notify.php'); exit;
        }
        $stmt_room->close();
    } else {
        // Nếu không chọn phòng thì để NULL
        $ma_phong = null;
    }

    // Chuẩn bị câu lệnh insert
    $sql = "INSERT INTO thiet_bi (ma_thietbi, ten_thietbi, loai_thietbi, ngay_cap, tinh_trang, gia_tien, ma_phong) VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $_SESSION['flash'] = [
            'title' => 'Lỗi hệ thống',
            'message' => 'Chuẩn bị câu lệnh thất bại: ' . htmlspecialchars($conn->error),
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }

    // Nếu ngày cấp rỗng thì để NULL trong database
    if (empty($ngay_cap)) {
        $ngay_cap = null;
    }

    // Bind các tham số — MySQLi chấp nhận PHP null và sẽ gửi NULL đúng cách
    $stmt->bind_param("sssssis", $ma_thietbi, $ten_thietbi, $loai_thietbi, $ngay_cap, $tinh_trang, $gia_tien, $ma_phong);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Thêm thiết bị thành công',
            'message' => 'Thiết bị đã được thêm vào hệ thống.',
            'color1' => '#1abc9c',
            'color2' => '#16a085',
            'link' => 'phong_thietbi.php',
            'link_text' => '← Quay về danh sách',
            'auto_redirect' => true,
            'auto_url' => 'phong_thietbi.php',
            'auto_seconds' => 2
        ];
        header('Location: notify.php');
        exit;
    } else {
        $err = addslashes($stmt->error);
        $stmt->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Lỗi khi thêm thiết bị',
            'message' => $err,
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php');
        exit;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Thêm thiết bị</title>
  <style>
    /* CSS giữ phong cách giống các trang quản lý (ảnh nền, overlay, hộp form mờ) */
    * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    html, body { height:100%; background: url('anh_deka/untra.jpg') no-repeat center center/cover; color:#fff; }
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.45);
      z-index: -1;
      backdrop-filter: blur(5px);
    }
    .page {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 15px;
    }

    .form-container {
      width: 100%;
      max-width: 900px;
      background: rgba(255,255,255,0.06);
      padding: 30px;
      border-radius: 14px;
      box-shadow: 0 12px 35px rgba(0,0,0,0.6);
      color: #fff;
    }

    h1 {
      text-align: center;
      font-size: 2rem;
      color: #ffd700;
      margin-bottom: 18px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px 18px;
      align-items: start;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
      color: #fff;
    }

    .field {
      margin-bottom: 10px;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"],
    select {
      width: 100%;
      padding: 10px 12px;
      border-radius: 10px;
      border: none;
      font-size: 15px;
      outline: none;
      background: rgba(255,255,255,0.95);
      color: #222;
    }

    .full {
      grid-column: 1 / -1;
    }

    .actions {
      grid-column: 1 / -1;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 12px;
      gap: 12px;
    }

    .btn {
      padding: 12px 20px;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      border: none;
    }

    .btn-submit {
      background: linear-gradient(135deg,#0053ba,#1a73e8);
      color: white;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    .btn-cancel {
      background: rgba(255,255,255,0.12);
      color: #fff;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 12px 18px;
      border-radius: 12px;
    }

    .help {
      font-size: 13px;
      color: rgba(255,255,255,0.85);
    }

    @media (max-width: 720px) {
      form { grid-template-columns: 1fr; }
      .actions { flex-direction: column; }
      .btn { width: 100%; }
    }
  </style>
</head>
<body>
  <div class="page">
    <div class="form-container">
      <h1>Thêm thiết bị</h1>
      <form method="POST">
        <div class="field">
          <label for="ma_thietbi">Mã thiết bị</label>
          <input id="ma_thietbi" name="ma_thietbi" type="text" required>
        </div>

        <div class="field">
          <label for="ten_thietbi">Tên thiết bị</label>
          <input id="ten_thietbi" name="ten_thietbi" type="text" required>
        </div>

        <div class="field">
          <label for="loai_thietbi">Loại thiết bị</label>
          <input id="loai_thietbi" name="loai_thietbi" type="text">
        </div>

        <div class="field">
          <label for="ngay_cap">Ngày cấp</label>
          <input id="ngay_cap" name="ngay_cap" type="date">
        </div>

        <div class="field">
          <label for="tinh_trang">Tình trạng</label>
          <input id="tinh_trang" name="tinh_trang" type="text">
        </div>

        <div class="field">
          <label for="gia_tien">Giá tiền (VNĐ)</label>
          <input id="gia_tien" name="gia_tien" type="number" min="0">
        </div>

        <div class="field full">
          <label for="ma_phong">Mã phòng</label>
          <select id="ma_phong" name="ma_phong" required>
            <option value="">--Chọn phòng--</option>
            <?php foreach ($rooms as $room): ?>
              <option value="<?= htmlspecialchars($room['ma_phong']) ?>" <?= $selected_room === $room['ma_phong'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($room['ten_phong']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="actions full">
          <a class="btn-cancel" href="phong_thietbi.php">← Quay lại</a>
          <button type="submit" class="btn btn-submit">Thêm</button>
        </div>
      </form>

      <p class="help full">Ghi chú: các trường có dấu * là bắt buộc.</p>
    </div>
  </div>
</body>
</html>