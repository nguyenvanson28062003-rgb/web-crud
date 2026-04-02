<?php
include 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$ma = $_REQUEST['ma_baotri'] ?? '';
if ($ma === '') {
    header("Location: phong_baotri.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("DELETE FROM bao_tri WHERE ma_baotri = ?");
    $stmt->bind_param("s", $ma);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Xóa thành công',
            'message' => "Đã xóa bảo trì mã " . htmlspecialchars($ma),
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
        $err = htmlspecialchars($stmt->error);
        $stmt->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Lỗi khi xóa',
            'message' => $err,
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'phong_baotri.php'
        ];
        header('Location: notify.php'); exit;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Xóa Bảo Trì</title></head>
<body>
  <h2>Xác nhận xóa bảo trì <?= htmlspecialchars($ma) ?></h2>
  <form method="POST" action="xoa_baotri.php?ma_baotri=<?= urlencode($ma) ?>">
    <button type="submit">Xóa</button>
    <a href="phong_baotri.php">Hủy</a>
  </form>
</body>
</html>