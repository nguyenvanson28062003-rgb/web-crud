<?php
include 'ket_noi.php';
session_start();

$thong_bao = '';

// Xử lý khi người dùng gửi form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tai_khoan = trim($_POST['tai_khoan'] ?? '');
    $mat_khau = trim($_POST['mat_khau'] ?? '');

    if (empty($tai_khoan) || empty($mat_khau)) {
        $thong_bao = "Vui lòng nhập đầy đủ tài khoản và mật khẩu!";
    } else {
        // Dùng prepared statement để tránh SQL injection
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $tai_khoan);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {
            // Kiểm tra mật khẩu đã hash
            if (password_verify($mat_khau, $row['password'])) {
                $_SESSION['tai_khoan'] = $tai_khoan;
                $_SESSION['user_id'] = $row['id'];
                $stmt->close();
                header("Location: menu.php");
                exit();
            } else {
                $thong_bao = "Sai mật khẩu!";
            }
        } else {
            $thong_bao = "Tài khoản không tồn tại!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng nhập</title>
  <style>
    /* --- CSS giữ nguyên hoàn toàn --- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body, html {
      height: 100%;
    }

    body {
      position: relative;
      overflow: hidden;
    }

    .background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('anh_deka/deka.jpg') no-repeat center center/cover;
      filter: blur(4px);
      z-index: -2;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: -1;
    }

    .form-container {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      padding: 40px 30px;
      border-radius: 16px;
      border: 1px solid rgba(255, 255, 255, 0.4);
      box-shadow: 0 6px 30px rgba(0, 0, 0, 0.6);
      width: 90%;
      max-width: 460px;
      color: white;
      margin: auto;
      margin-top: 80px;
      transition: 0.3s ease;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-family: 'Times New Roman', Times, serif;
      font-size: 28px;
      color: #fff;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
    }

    label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      color: #fff;
      font-weight: bold;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      background: rgba(255, 255, 255, 0.85);
      color: #000;
      outline: none;
      transition: 0.2s;
    }

    input:focus {
      box-shadow: 0 0 5px #66aaff;
    }

    .remember {
      display: flex;
      align-items: center;
      margin-top: 15px;
      color: white;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
      font-size: 14px;
    }

    .remember input {
      margin-right: 8px;
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.1s ease;
    }

    button:hover {
      background-color: #0056b3;
      transform: scale(1.02);
    }

    .extra-links {
      margin-top: 20px;
      text-align: center;
      font-size: 14px;
      color: white;
    }

    .extra-links a {
      color: #ffd700;
      text-decoration: none;
    }

    .extra-links a:hover {
      text-decoration: underline;
    }

    .footer {
      margin-top: 30px;
      text-align: center;
      color: white;
      font-size: 13px;
      text-shadow: 1px 1px 2px black;
    }

    h1{
        color: lightblue;
        text-align: center;
        font-family: 'Times New Roman', Times, serif;
        padding: 40px;
        margin-bottom: 40;
    }

    .truong{
        color: lightblue;
    }

    .son{
        color: red;
    }

    @media (max-width: 500px) {
      .form-container {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="background"></div>
  <div class="overlay"></div>
  <h1>Trường Đại học Hòa Bình - Hệ thống quản lí cơ sở vật chất</h1>

  <div class="form-container">
    <h2>LOGIN NOW</h2>

    <!-- Hiển thị thông báo lỗi -->
    <?php if (!empty($thong_bao)): ?>
      <p style="color: yellow; text-align:center; margin-bottom:15px;">
        <?= htmlspecialchars($thong_bao) ?>
      </p>
    <?php endif; ?>

    <form action="dang_nhap.php" method="POST">
      <label for="tk">Nhập tài khoản</label>
      <input type="text" name="tai_khoan" id="tk" placeholder="Tên đăng nhập" required>

      <label for="dn">Nhập mật khẩu</label>
      <input type="password" id="dn" name="mat_khau" placeholder="Mật khẩu" required>

      <div class="remember">
        <input type="checkbox" id="remember">
        <label for="remember">Lưu mật khẩu</label>
      </div>

      <button type="submit">Đăng nhập</button>
    </form>

    <div class="extra-links">
      <p>Bạn chưa có tài khoản? <a href="dang_ki.php">Đăng ký</a></p>
    </div>
  </div>

  <div class="footer">
    <p>© 2025 - <b class="truong">Trường Đại học Hòa Bình</b> - <b class="son">Nguyễn Văn Sơn</b></p>
  </div>

</body>
</html>