<?php
include 'ket_noi.php'; // Kết nối đến CSDL

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy dữ liệu từ form và loại bỏ khoảng trắng đầu/cuối
    $username = trim($_POST["username"] ?? '');
    $password = trim($_POST["password"] ?? '');
    $confirm_password = trim($_POST["confirm_password"] ?? '');

    // Kiểm tra các trường có bị rỗng không
    if (empty($username) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin!'); window.history.back();</script>";
        exit;
    }

    // Kiểm tra mật khẩu nhập lại
    if ($password !== $confirm_password) {
        echo "<script>alert('Mật khẩu nhập lại không khớp!'); window.history.back();</script>";
        exit;
    }

    // Kiểm tra tài khoản đã tồn tại hay chưa (sử dụng Prepared Statement)
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        echo "<script>alert('Tên người dùng đã tồn tại!'); window.history.back();</script>";
        exit;
    }

    // Mã hóa mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Thêm người dùng mới vào bảng
    $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $insert->bind_param("ss", $username, $hashed_password);

    if ($insert->execute()) {
        $insert->close();
        $conn->close();
        echo "<script>alert('Đăng ký thành công!'); window.location='dang_nhap.php';</script>";
        exit;
    } else {
        $err = addslashes($conn->error);
        $insert->close();
        $conn->close();
        echo "<script>alert('Lỗi hệ thống: " . $err . "'); window.history.back();</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng ký</title>
  <style>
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
      background: url('anh_deka/sieu_nhan_deka.jpg') no-repeat center center/cover;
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

    .content-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 40px 20px;
    }

    h1 {
      color: #add8e6;
      font-family: 'Times New Roman', Times, serif;
      font-size: 28px;
      margin-bottom: 40px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6);
      font-weight: normal;
      line-height: 1.4;
      text-align: center;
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
      transition: 0.3s ease;
      text-align: left;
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

    .checkbox {
      display: flex;
      align-items: center;
      margin-top: 15px;
      font-size: 14px;
      color: white;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .checkbox input {
      margin-right: 8px;
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 12px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.1s ease;
    }

    button:hover {
      background-color: #218838;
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

    .truong {
      color: lightblue;
    }

    .son {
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

  <div class="content-wrapper">
    <h1>Trường Đại học Hòa Bình - Đăng ký tài khoản hệ thống</h1>

    <div class="form-container">
      <h2>REGISTER NOW</h2>
      <form action="dang_ki.php" method="POST">
        <label for="username">Tên người dùng</label>
        <input type="text" id="username" name="username" placeholder="Nhập tài khoản" required>

        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password" placeholder="Nhập mật khẩu" required>

        <label for="confirm_password">Nhập lại mật khẩu</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Nhập lại mật khẩu" required>

        <div class="checkbox">
          <input type="checkbox" id="terms" required>
          <label for="terms">Lưu mật khẩu</label>
        </div>

        <button type="submit">Đăng ký</button>
      </form>

      <div class="extra-links">
        <p>Đã có tài khoản? <a href="dang_nhap.php">Đăng nhập</a></p>
      </div>
    </div>

    <div class="footer">
      <p>© 2025 - <b class="truong">Trường Đại học Hòa Bình</b> - <b class="son">Nguyễn Văn Sơn</b></p>
    </div>
  </div>

</body>
</html>