<?php
include 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$ma_thietbi = $_REQUEST['ma_thietbi'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ma_thietbi_post = $_POST['ma_thietbi'] ?? '';
    if ($ma_thietbi_post === '') {
        $_SESSION['flash'] = [
            'title' => 'Lỗi dữ liệu',
            'message' => 'Mã thiết bị không hợp lệ',
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'phong_thietbi.php'
        ];
        header('Location: notify.php'); exit;
    }

    $kiemtra = $conn->prepare("SELECT 1 FROM thiet_bi WHERE ma_thietbi = ?");
    $kiemtra->bind_param("s", $ma_thietbi_post);
    $kiemtra->execute();
    $kiemtra->store_result();

    if ($kiemtra->num_rows > 0) {
        $sql = $conn->prepare("DELETE FROM thiet_bi WHERE ma_thietbi = ?");
        $sql->bind_param("s", $ma_thietbi_post);
        if ($sql->execute()) {
            $sql->close();
            $kiemtra->close();
            $conn->close();
            $_SESSION['flash'] = [
                'title' => 'Xóa thành công',
                'message' => "Đã xoá thiết bị $ma_thietbi_post thành công!",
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
            $err = addslashes($sql->error);
            $sql->close();
            $kiemtra->close();
            $conn->close();
            $_SESSION['flash'] = [
                'title' => 'Lỗi khi xoá thiết bị',
                'message' => $err,
                'color1' => '#e74c3c',
                'color2' => '#c0392b',
                'link' => 'phong_thietbi.php'
            ];
            header('Location: notify.php'); exit;
        }
    } else {
        $kiemtra->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Không tìm thấy',
            'message' => "Không tìm thấy thiết bị có mã $ma_thietbi_post",
            'color1' => '#e67e22',
            'color2' => '#d35400',
            'link' => 'phong_thietbi.php'
        ];
        header('Location: notify.php'); exit;
    }
} else {
    if ($ma_thietbi === '') {
        header("Location: phong_thietbi.php");
        exit();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Xóa thiết bị</title></head>
<body>
  <h2>Xác nhận xóa thiết bị <?= htmlspecialchars($ma_thietbi) ?></h2>
  <form method="POST" action="xoa_thietbi.php">
    <input type="hidden" name="ma_thietbi" value="<?= htmlspecialchars($ma_thietbi) ?>">
    <button type="submit" onclick="return confirm('Bạn chắc chắn muốn xóa thiết bị này?');">Xóa thiết bị</button>
    <a href="phong_thietbi.php">Hủy</a>
  </form>
</body>
</html>