<?php
include 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ma_phong = trim($_POST['ma_phong'] ?? '');
    $ten_phong = trim($_POST['ten_phong'] ?? '');
    $loai_phong = trim($_POST['loai_phong'] ?? '');
    $so_luong = isset($_POST['so_luong']) ? (int)$_POST['so_luong'] : 0;
    $trang_thai = trim($_POST['trang_thai'] ?? '');
    $vi_tri = trim($_POST['vi_tri'] ?? '');

    if ($ma_phong === '' || $ten_phong === '') {
        $_SESSION['flash'] = [
            'title' => 'Lỗi dữ liệu',
            'message' => 'Vui lòng nhập mã phòng và tên phòng',
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }

    $check = $conn->prepare("SELECT 1 FROM phong_may WHERE ma_phong = ?");
    $check->bind_param("s", $ma_phong);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        $_SESSION['flash'] = [
            'title' => 'Mã phòng đã tồn tại',
            'message' => 'Vui lòng sử dụng mã khác',
            'color1' => '#ff4e50',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }
    $check->close();

    $stmt = $conn->prepare("INSERT INTO phong_may (ma_phong, ten_phong, loai_phong, so_luong, trang_thai, vi_tri) VALUES (?, ?, ?, ?, ?, ?)");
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
    $stmt->bind_param("sssiss", $ma_phong, $ten_phong, $loai_phong, $so_luong, $trang_thai, $vi_tri);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Thêm phòng thành công',
            'message' => 'Phòng đã được thêm vào hệ thống.',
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
        $err = addslashes($stmt->error);
        $stmt->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Lỗi khi thêm phòng',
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
  <title>Thêm Phòng Mới</title>
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body, html {
      height: 100%;
      background: url('anh_deka/sieu_nhan_phep_thuat.jpg') no-repeat center center/cover fixed;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }
    .overlay {
      position: fixed;
      top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(0,0,0,0.45);
      z-index: -1;
    }
    .form-container {
      background: rgba(255, 255, 255, 0.22);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      padding: 40px 60px;
      border-radius: 20px;
      max-width: 800px;
      width: 100%;
      box-shadow: 0 12px 35px rgba(0,0,0,0.3);
      color: #222;
    }
    h2 {
      font-family: 'Times New Roman', Times, serif;
      font-size: 36px;
      margin-bottom: 45px;
      text-align: center;
      color: #111;
      text-shadow: 1px 1px 4px rgba(255,255,255,0.7);
    }
    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      column-gap: 40px;
      row-gap: 25px;
      align-items: center;
    }
    label {
      font-weight: 600;
      font-size: 18px;
      color: #222;
      justify-self: end;
      padding-right: 10px;
    }
    input[type="text"],
    input[type="number"],
    select {
      width: 100%;
      padding: 10px 14px;
      font-size: 16px;
      border-radius: 12px;
      border: 2px solid #aaa;
      transition: border-color 0.3s ease;
      justify-self: start;
      outline: none;
    }
    input[type="text"]:focus,
    input[type="number"]:focus,
    select:focus {
      border-color: #007bff;
      box-shadow: 0 0 6px #66aaff;
    }
    .full-width {
      grid-column: 1 / span 2;
      margin-top: 40px;
      display: flex;
      gap: 30px;
      justify-content: center;
    }
    button {
      flex: 1;
      padding: 14px 0;
      font-size: 20px;
      font-weight: 700;
      border-radius: 14px;
      border: none;
      cursor: pointer;
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
      transition: background-color 0.3s ease, transform 0.15s ease;
    }
    .btn-submit {
      background: linear-gradient(135deg, #0053ba, #1a73e8);
      color: white;
      text-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }
    .btn-submit:hover {
      background: linear-gradient(135deg, #003d8a, #155ab7);
      transform: scale(1.05);
      box-shadow: 0 9px 28px rgba(0,0,0,0.35);
    }
    .btn-cancel {
      background: #f0f0f0;
      color: #555;
      box-shadow: none;
    }
    .btn-cancel:hover {
      background: #ccc;
      color: #222;
      transform: scale(1.04);
      box-shadow: 0 7px 20px rgba(0,0,0,0.1);
    }
    @media (max-width: 720px) {
      form {
        grid-template-columns: 1fr;
      }
      label {
        justify-self: start;
        padding-right: 0;
      }
      .full-width {
        flex-direction: column;
      }
      button {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <div class="overlay"></div>
  <div class="form-container">
    <h2>Thêm Phòng Mới</h2>
    <form action="them_phong.php" method="POST">
      <label for="ma_phong">Mã phòng <span style="color:red;">*</span></label>
      <input type="text" id="ma_phong" name="ma_phong" required placeholder="VD: C204" />

      <label for="ten_phong">Tên phòng <span style="color:red;">*</span></label>
      <input type="text" id="ten_phong" name="ten_phong" required placeholder="VD: Phòng Lab" />

      <label for="loai_phong">Loại phòng <span style="color:red;">*</span></label>
      <select id="loai_phong" name="loai_phong" required>
        <option value="" disabled selected>Chọn loại phòng</option>
        <option value="Thực hành">Thực hành</option>
        <option value="Lưu trữ">Lưu trữ</option>
        <option value="Bảo trì">Bảo trì</option>
        <option value="Khác">Khác</option>
      </select>

      <label for="so_luong">Số lượng máy <span style="color:red;">*</span></label>
      <input type="number" id="so_luong" name="so_luong" min="1" required placeholder="VD: 30" />

      <label for="trang_thai">Trạng thái</label>
      <select id="trang_thai" name="trang_thai">
        <option value="Trống">Trống</option>
        <option value="Đang sử dụng">Đang sử dụng</option>
      </select>

      <label for="vi_tri">Vị trí</label>
      <input type="text" id="vi_tri" name="vi_tri" placeholder="VD: Tầng 2" />

      <div class="full-width">
        <button type="submit" class="btn-submit">Thêm phòng</button>
        <button type="button" onclick="window.location.href='phong_may.php'" class="btn-cancel">Hủy</button>
      </div>
    </form>
  </div>

</body>
</html>