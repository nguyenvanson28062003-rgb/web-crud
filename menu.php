<?php
session_start();

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

// Lấy tên người dùng từ session
$tai_khoan = $_SESSION['tai_khoan'];

// Nếu người dùng bấm "Đăng xuất"
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: dang_nhap.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Menu</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      font-family: Arial, sans-serif;
    }

    /* Ảnh nền */
    .background {
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background: url('anh_deka/sieu_nhan_cuong_phong.jpg') no-repeat center center/cover;
      filter: blur(5px);
      z-index: -2;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: -1;
    }

    header {
      background-color: rgba(0, 123, 255, 0.8);
      color: lightcoral;
      padding: 20px;
      text-align: center;
      font-size: 26px;
      font-weight: bold;
      text-shadow: 1px 1px 3px black;
    }

    .welcome {
      text-align: center;
      margin-top: 20px;
      color: #fff;
      font-size: 18px;
      text-shadow: 1px 1px 2px black;
    }

    .logout {
      display: block;
      text-align: center;
      margin: 15px auto;
      width: 160px;
      padding: 10px;
      background-color: #dc3545;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: 0.3s;
    }

    .logout:hover {
      background-color: #b02a37;
      transform: scale(1.05);
    }

    .container {
      padding: 50px 20px;
      max-width: 1000px;
      margin: auto;
    }

    h2 {
      text-align: center;
      margin-bottom: 40px;
      color: lightblue;
      text-shadow: 1px 1px 3px black;
    }

    .menu {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .menu-item {
      background-color: lightskyblue;
      border-radius: 12px;
      width: 280px;
      text-align: center;
      padding: 35px 25px;
      text-decoration: none;
      color: white;
      font-size: 20px;
      font-weight: bold;
      transition: 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
    }

    .menu-item:hover {
      background-color: #007bff;
      color: white;
      transform: scale(1.05);
    }

    footer {
      text-align: center;
      margin-top: 60px;
      color: white;
      font-size: 14px;
      text-shadow: 1px 1px 3px black;
    }

    .truong {
      color: lightblue;
    }

    .son {
      color: lightcoral;
    }
  </style>
</head>
<body>

  <!-- Nền -->
  <div class="background"></div>
  <div class="overlay"></div>

  <!-- Tiêu đề -->
  <header>Hệ thống quản lý cơ sở vật chất</header>

  <!-- Hiển thị tên người dùng và nút đăng xuất -->
  <div class="welcome">
    Tài khoản đăng nhập : <b><?= htmlspecialchars($tai_khoan) ?></b> 
  </div>
  <a href="?logout=true" class="logout">Đăng xuất</a>

  <!-- Nội dung chính -->
  <div class="container">
    <h2>Chọn chức năng quản lý</h2>
    <div class="menu">
      <a href="phong_may.php" class="menu-item">Quản lý Phòng Máy</a>
      <a href="phong_thietbi.php" class="menu-item">Quản lý Thiết Bị</a>
      <a href="phong_baotri.php" class="menu-item">Quản lý Bảo Trì</a>
    </div>
  </div>

  <!-- Chân trang -->
  <footer>
    © 2025 - <b class="truong">Trường Đại học Hòa Bình</b> - <b class="son">Nguyễn Văn Sơn</b>
  </footer>

</body>
</html>