<?php
include 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$ma_baotri = $_GET['ma_baotri'] ?? '';
if ($ma_baotri === '') {
    die("Chưa xác định mã bảo trì!");
}

$stmt = $conn->prepare("SELECT * FROM bao_tri WHERE ma_baotri = ?");
$stmt->bind_param("s", $ma_baotri);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $stmt->close();
    die("Mã bảo trì không tồn tại!");
}
$data = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ma_thietbi    = trim($_POST['ma_thietbi'] ?? '');
    $ngay_baotri   = $_POST['ngay_baotri'] ?? '';
    $chiphi        = !empty($_POST['chiphi']) ? (int)$_POST['chiphi'] : 0;
    $noidung       = trim($_POST['noidung'] ?? '');
    $nguoiphutrach = trim($_POST['nguoiphutrach'] ?? '');

    if ($ma_thietbi === '' || $ngay_baotri === '' || $noidung === '' || $nguoiphutrach === '') {
        $_SESSION['flash'] = [
            'title' => 'Lỗi dữ liệu',
            'message' => 'Vui lòng điền đầy đủ thông tin.',
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'javascript:history.back()'
        ];
        header('Location: notify.php'); exit;
    }

    $update = $conn->prepare("UPDATE bao_tri SET ma_thietbi=?, ngay_baotri=?, chiphi=?, noidung=?, nguoiphutrach=? WHERE ma_baotri=?");
    $update->bind_param("ssisss", $ma_thietbi, $ngay_baotri, $chiphi, $noidung, $nguoiphutrach, $ma_baotri);

    if ($update->execute()) {
        $update->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Cập nhật thành công',
            'message' => 'Cập nhật thông tin bảo trì thành công!',
            'color1' => '#1abc9c',
            'color2' => '#16a085',
            'link' => 'phong_baotri.php',
            'link_text' => '← Quay về danh sách',
            'auto_redirect' => true,
            'auto_url' => 'phong_baotri.php',
            'auto_seconds' => 2
        ];
        header('Location: notify.php'); exit;
    } else {
        $err = htmlspecialchars($update->error);
        $update->close();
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
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sửa Bảo Trì</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: url('anh_deka/z7126889274400_865633081b491348425d54545b2d5949.jpg') no-repeat center/cover; margin:0; padding:20px;}
body::after { content:""; position: fixed; inset:0; background-color: rgba(0,0,0,0.55); z-index:-1;}
.form-container { max-width:500px; margin:60px auto; background: rgba(255,255,255,0.97); padding:25px 30px; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,0.3);}
h2 { text-align:center; margin-bottom:20px; color:#4B3E8F; font-size:1.6rem;}
label { display:block; margin-bottom:5px; font-weight:600; font-size:0.95rem;}
input[type="text"], input[type="number"], input[type="date"] { width:100%; padding:8px 12px; border:1.8px solid #4B3E8F; border-radius:6px; margin-bottom:12px; font-size:0.95rem;}
input:focus { border-color:#7B68EE; box-shadow:0 0 5px #7B68EE; outline:none;}
button{ background:#4B3E8F; color:white; font-weight:700; font-size:1rem; padding:10px 40px; border:none; border-radius:25px; cursor:pointer; transition:0.3s; display:block; margin:15px auto 0;}
button:hover { background:#7B68EE; transform: scale(1.05);}
.thongbao { text-align:center; color:white; padding:12px; border-radius:8px; margin-bottom:15px; font-size:0.95rem;}
</style>
</head>
<body>
<div class="form-container">
    <h2>Sửa Thông Tin Bảo Trì</h2>

    <form method="POST" autocomplete="off">
        <label for="ma_baotri">Mã bảo trì</label>
        <input type="text" id="ma_baotri" name="ma_baotri" value="<?= htmlspecialchars($data['ma_baotri']) ?>" readonly>

        <label for="ma_thietbi">Mã thiết bị</label>
        <input type="text" id="ma_thietbi" name="ma_thietbi" value="<?= htmlspecialchars($data['ma_thietbi']) ?>" required>

        <label for="ngay_baotri">Ngày bảo trì</label>
        <input type="date" id="ngay_baotri" name="ngay_baotri" value="<?= htmlspecialchars($data['ngay_baotri']) ?>" required>

        <label for="chiphi">Chi phí (VNĐ)</label>
        <input type="number" id="chiphi" name="chiphi" min="0" step="1000" value="<?= htmlspecialchars($data['chiphi'] ?? ($data['chi_phi'] ?? 0)) ?>" required>

        <label for="noidung">Nội dung bảo trì</label>
        <input type="text" id="noidung" name="noidung" value="<?= htmlspecialchars($data['noidung'] ?? ($data['noi_dung'] ?? '')) ?>" required>

        <label for="nguoiphutrach">Người phụ trách</label>
        <input type="text" id="nguoiphutrach" name="nguoiphutrach" value="<?= htmlspecialchars($data['nguoiphutrach'] ?? ($data['nguoi_phu_trach'] ?? '')) ?>" required>

        <button type="submit">Cập nhật</button>
    </form>
    <p><a href="phong_baotri.php">← Quay lại danh sách</a></p>
</div>
</body>
</html>