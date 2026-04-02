<?php
require_once 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$ma_phong = $_GET['ma_phong'] ?? '';
if ($ma_phong === '') {
    header("Location: phong_may.php");
    exit();
}

$stmt = $conn->prepare("SELECT ma_phong, ten_phong, loai_phong, so_luong, trang_thai, vi_tri FROM phong_may WHERE ma_phong = ?");
$stmt->bind_param("s", $ma_phong);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    die("Mã phòng không tồn tại!");
}
$data = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten_phong = trim($_POST['ten_phong'] ?? '');
    $loai_phong = trim($_POST['loai_phong'] ?? '');
    $so_luong = isset($_POST['so_luong']) ? (int)$_POST['so_luong'] : 0;
    $trang_thai = trim($_POST['trang_thai'] ?? '');
    $vi_tri = trim($_POST['vi_tri'] ?? '');

    if ($ten_phong === '') {
        $_SESSION['flash'] = [
            'title' => 'Lỗi dữ liệu',
            'message' => 'Tên phòng không được để trống.',
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }

    $u = $conn->prepare("UPDATE phong_may SET ten_phong = ?, loai_phong = ?, so_luong = ?, trang_thai = ?, vi_tri = ? WHERE ma_phong = ?");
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
    $u->bind_param("ssisss", $ten_phong, $loai_phong, $so_luong, $trang_thai, $vi_tri, $ma_phong);
    if ($u->execute()) {
        $u->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Cập nhật thành công',
            'message' => 'Thông tin phòng đã được cập nhật.',
            'color1' => '#1abc9c',
            'color2' => '#16a085',
            'link' => 'phong_may.php',
            'link_text' => '← Quay về danh sách',
            'auto_redirect' => true,
            'auto_url' => 'phong_may.php',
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
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sửa Thông Tin Phòng</title>
  <style>
    /* CSS phù hợp với phong cách hiện tại của dự án - giữ nguyên look & feel */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    html, body { height: 100%; background: url('anh_deka/z7126891211553_4171e09575992e0b6f68be3e3b3afa7a.jpg') no-repeat center center/cover; color: #222; }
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
      background: rgba(255, 255, 255, 0.12);
      padding: 34px;
      border-radius: 16px;
      box-shadow: 0 12px 35px rgba(0,0,0,0.45);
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
      gap: 14px 22px;
      align-items: center;
    }

    label.field-label {
      display: block;
      margin-bottom: 6px;
      font-weight: 700;
      color: #fff;
    }

    .field {
      margin-bottom: 10px;
    }

    input[type="text"],
    input[type="number"],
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

    .full { grid-column: 1 / -1; }

    .actions {
      grid-column: 1 / -1;
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 12px;
    }

    .btn {
      padding: 12px 20px;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      border: none;
    }

    .btn-save {
      background: linear-gradient(135deg,#007bff,#0056b3);
      color: white;
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    }

    .btn-save:hover { transform: translateY(-2px); }

    .btn-cancel {
      background: rgba(255,255,255,0.12);
      color: white;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 12px 18px;
      border-radius: 12px;
    }

    .note {
      margin-top: 14px;
      color: rgba(255,255,255,0.9);
      font-size: 14px;
      text-align: center;
    }

    @media (max-width: 720px) {
      form { grid-template-columns: 1fr; }
      .actions { justify-content: center; flex-direction: column; }
      .btn { width: 100%; }
    }
  </style>
</head>
<body>
  <div class="page">
    <div class="form-container">
      <h1>Sửa Thông Tin Phòng <?= htmlspecialchars($data['ma_phong']) ?></h1>
      <form method="POST">
        <div class="field full">
          <label class="field-label" for="ma_phong">Mã phòng</label>
          <input id="ma_phong" name="ma_phong" type="text" value="<?= htmlspecialchars($data['ma_phong']) ?>" readonly>
        </div>

        <div class="field">
          <label class="field-label" for="ten_phong">Tên phòng</label>
          <input id="ten_phong" name="ten_phong" type="text" value="<?= htmlspecialchars($data['ten_phong']) ?>" required>
        </div>

        <div class="field">
          <label class="field-label" for="loai_phong">Loại phòng</label>
          <input id="loai_phong" name="loai_phong" type="text" value="<?= htmlspecialchars($data['loai_phong']) ?>">
        </div>

        <div class="field">
          <label class="field-label" for="so_luong">Số lượng máy</label>
          <input id="so_luong" name="so_luong" type="number" min="1" value="<?= htmlspecialchars($data['so_luong']) ?>">
        </div>

        <div class="field">
          <label class="field-label" for="trang_thai">Trạng thái</label>
          <input id="trang_thai" name="trang_thai" type="text" value="<?= htmlspecialchars($data['trang_thai']) ?>">
        </div>

        <div class="field">
          <label class="field-label" for="vi_tri">Vị trí</label>
          <input id="vi_tri" name="vi_tri" type="text" value="<?= htmlspecialchars($data['vi_tri']) ?>">
        </div>

        <div class="actions">
          <a class="btn-cancel" href="phong_may.php">← Quay lại</a>
          <button type="submit" class="btn btn-save">Cập nhật</button>
        </div>
      </form>

      <p class="note">Sau khi cập nhật hệ thống sẽ chuyển bạn về danh sách phòng.</p>
    </div>
  </div>
</body>
</html>