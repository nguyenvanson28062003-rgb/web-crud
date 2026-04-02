<?php
include 'ket_noi.php';
session_start();

if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$ma_thietbi = trim($_GET['ma_thietbi'] ?? $_GET['id'] ?? '');
if ($ma_thietbi === '') {
    header("Location: phong_thietbi.php");
    exit();
}

$stmt = $conn->prepare("SELECT ma_thietbi, ten_thietbi, loai_thietbi, ngay_cap, tinh_trang, gia_tien, ma_phong FROM thiet_bi WHERE ma_thietbi = ?");
$stmt->bind_param("s", $ma_thietbi);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    die("Không tìm thấy thiết bị có mã " . htmlspecialchars($ma_thietbi));
}

$data = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten_thietbi  = trim($_POST['ten_thietbi'] ?? '');
    $loai_thietbi = trim($_POST['loai_thietbi'] ?? '');
    $ngay_cap     = $_POST['ngay_cap'] ?? '';
    $tinh_trang   = trim($_POST['tinh_trang'] ?? '');
    $gia_tien     = isset($_POST['gia_tien']) ? (int)$_POST['gia_tien'] : 0;
    $ma_phong     = trim($_POST['ma_phong'] ?? '');

    if ($ten_thietbi === '') {
        $_SESSION['flash'] = [
            'title' => 'Lỗi dữ liệu',
            'message' => 'Tên thiết bị không được để trống.',
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }

    $u = $conn->prepare("UPDATE thiet_bi SET ten_thietbi = ?, loai_thietbi = ?, ngay_cap = ?, tinh_trang = ?, gia_tien = ?, ma_phong = ? WHERE ma_thietbi = ?");
    if (!$u) {
        $_SESSION['flash'] = [
            'title' => 'Lỗi hệ thống',
            'message' => 'Chuẩn bị câu lệnh thất bại: ' . htmlspecialchars($conn->error),
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }
    $u->bind_param("ssssiss", $ten_thietbi, $loai_thietbi, $ngay_cap, $tinh_trang, $gia_tien, $ma_phong, $ma_thietbi);

    if ($u->execute()) {
        $u->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Cập nhật thành công',
            'message' => 'Thông tin thiết bị đã được cập nhật.',
            'color1' => '#1abc9c',
            'color2' => '#16a085',
            'link' => 'phong_thietbi.php',
            'link_text' => '← Quay về danh sách',
            'auto_redirect' => true,
            'auto_url' => 'phong_thietbi.php',
            'auto_seconds' => 2
        ];
        header('Location: notify.php'); exit;
    } else {
        $err = htmlspecialchars($u->error);
        $u->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Lỗi khi cập nhật',
            'message' => $err,
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sửa Thiết Bị</title>
  <style>
    /* CSS giữ phong cách giống các trang quản lý thiết bị của bạn (giữ nguyên look-and-feel) */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    html, body { height: 100%; }

    body {
      background: url('anh_deka/untra.jpg') no-repeat center center/cover;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 15px;
      color: #fff;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.45);
      z-index: -1;
      backdrop-filter: blur(5px);
    }

    .form-container {
      width: 100%;
      max-width: 760px;
      background: rgba(255,255,255,0.06);
      padding: 26px 28px;
      border-radius: 12px;
      box-shadow: 0 12px 35px rgba(0,0,0,0.5);
      color: #fff;
    }

    h1, h2 {
      font-size: 1.8rem;
      color: #ffd700;
      text-align: center;
      margin-bottom: 18px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px 18px;
      align-items: center;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
      color: #fff;
    }

    .field {
      margin-bottom: 8px;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"],
    select {
      width: 100%;
      padding: 10px 12px;
      border-radius: 8px;
      border: none;
      font-size: 15px;
      outline: none;
      background: rgba(255,255,255,0.92);
      color: #222;
    }

    .full {
      grid-column: 1 / -1;
    }

    .actions {
      grid-column: 1 / -1;
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 8px;
    }

    .btn {
      padding: 10px 16px;
      border-radius: 10px;
      border: none;
      cursor: pointer;
      font-weight: 700;
    }

    .btn-save { background: linear-gradient(45deg,#2ecc71,#27ae60); color: #fff; }
    .btn-save:hover { transform: translateY(-2px); }

    .btn-back {
      background: #3498db;
      color: #fff;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .btn-back:hover { transform: translateY(-2px); }

    @media (max-width: 720px) {
      form { grid-template-columns: 1fr; }
      .actions { justify-content: center; }
    }

    /* Small helper to space the readonly field nicely */
    .readonly {
      background: rgba(255,255,255,0.85);
      color: #222;
    }

    .links {
      margin-top: 12px;
      text-align: center;
    }

    .links a {
      color: #ffd700;
      text-decoration: none;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Sửa Thiết Bị <?= htmlspecialchars($data['ma_thietbi']) ?></h2>

    <form method="POST" autocomplete="off">
      <div class="field full">
        <label for="ma_thietbi">Mã thiết bị</label>
        <input id="ma_thietbi" name="ma_thietbi" class="readonly" value="<?= htmlspecialchars($data['ma_thietbi']) ?>" readonly>
      </div>

      <div class="field">
        <label for="ten_thietbi">Tên thiết bị</label>
        <input id="ten_thietbi" name="ten_thietbi" type="text" value="<?= htmlspecialchars($data['ten_thietbi']) ?>" required>
      </div>

      <div class="field">
        <label for="loai_thietbi">Loại thiết bị</label>
        <input id="loai_thietbi" name="loai_thietbi" type="text" value="<?= htmlspecialchars($data['loai_thietbi']) ?>">
      </div>

      <div class="field">
        <label for="ngay_cap">Ngày cấp</label>
        <input id="ngay_cap" name="ngay_cap" type="date" value="<?= htmlspecialchars($data['ngay_cap']) ?>">
      </div>

      <div class="field">
        <label for="tinh_trang">Tình trạng</label>
        <input id="tinh_trang" name="tinh_trang" type="text" value="<?= htmlspecialchars($data['tinh_trang']) ?>">
      </div>

      <div class="field">
        <label for="gia_tien">Giá tiền (VNĐ)</label>
        <input id="gia_tien" name="gia_tien" type="number" min="0" step="1000" value="<?= htmlspecialchars($data['gia_tien'] ?? 0) ?>">
      </div>

      <div class="field full">
        <label for="ma_phong">Mã phòng</label>
        <input id="ma_phong" name="ma_phong" type="text" value="<?= htmlspecialchars($data['ma_phong']) ?>">
      </div>

      <div class="actions">
        <a class="btn btn-back" href="phong_thietbi.php">← Quay lại</a>
        <button type="submit" class="btn btn-save">Cập nhật</button>
      </div>

    </form>

    <div class="links">
      <a href="phong_thietbi.php">← Quay về danh sách thiết bị</a>
    </div>
  </div>
</body>
</html>