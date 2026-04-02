<?php
include 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Thêm Bảo Trì</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: url('anh_deka/r1.jpg') no-repeat center/cover; margin:0; padding:20px;}
body::after { content:""; position: fixed; inset:0; background-color: rgba(0,0,0,0.55); z-index:-1;}
.form-container { max-width:500px; margin:60px auto; background: rgba(255,255,255,0.97); padding:25px 30px; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,0.3);}
h2 { text-align:center; margin-bottom:20px; color:#4B3E8F; font-size:1.6rem;}
label { display:block; margin-bottom:5px; font-weight:600; font-size:0.95rem;}
input[type="text"], input[type="number"], input[type="date"] { width:100%; padding:8px 12px; border:1.8px solid #4B3E8F; border-radius:6px; margin-bottom:12px; font-size:0.95rem;}
input:focus { border-color:#7B68EE; box-shadow:0 0 5px #7B68EE; outline:none;}
button { background:#4B3E8F; color:white; font-weight:700; font-size:1rem; padding:10px 40px; border:none; border-radius:25px; cursor:pointer; transition:0.3s; display:block; margin:15px auto 0;}
button:hover { background:#7B68EE; transform: scale(1.05);}
.thongbao { text-align:center; color:white; padding:12px; border-radius:8px; margin-bottom:15px; font-size:0.95rem;}
</style>
</head>
<body>
<div class="form-container">
    <h2>Thêm Thông Tin Bảo Trì</h2>

    <form method="POST" action="bao_tri_thanhcong.php" autocomplete="off">
        <label for="ma_baotri">Mã bảo trì</label>
        <input type="text" id="ma_baotri" name="ma_baotri" required>

        <label for="ma_thietbi">Mã thiết bị</label>
        <input type="text" id="ma_thietbi" name="ma_thietbi" required>

        <label for="ngay_baotri">Ngày bảo trì</label>
        <input type="date" id="ngay_baotri" name="ngay_baotri" required>

        <label for="chiphi">Chi phí (VNĐ)</label>
        <input type="number" id="chiphi" name="chiphi" min="0" step="1000" value="0" required>

        <label for="noidung">Nội dung bảo trì</label>
        <input type="text" id="noidung" name="noidung" required>

        <label for="nguoiphutrach">Người phụ trách</label>
        <input type="text" id="nguoiphutrach" name="nguoiphutrach" required>

        <button type="submit">Thêm</button>
    </form>
    <p><a href="phong_baotri.php">← Quay lại danh sách</a></p>
</div>
</body>
</html>