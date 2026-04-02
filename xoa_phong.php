<?php
require_once 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$ma_phong = $_REQUEST['ma_phong'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ma_phong_post = $_POST['ma_phong'] ?? '';
    if ($ma_phong_post === '') {
        $_SESSION['flash'] = [
            'title' => 'Lỗi dữ liệu',
            'message' => 'Mã phòng không hợp lệ',
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'link' => 'phong_may.php'
        ];
        header('Location: notify.php'); exit;
    }

    $kiemtra = $conn->prepare("SELECT 1 FROM phong_may WHERE ma_phong = ?");
    $kiemtra->bind_param("s", $ma_phong_post);
    $kiemtra->execute();
    $kiemtra->store_result();

    if ($kiemtra->num_rows > 0) {
        $sql = $conn->prepare("DELETE FROM phong_may WHERE ma_phong = ?");
        $sql->bind_param("s", $ma_phong_post);
        if ($sql->execute()) {
            $sql->close();
            $kiemtra->close();
            $conn->close();
            $_SESSION['flash'] = [
                'title' => 'Xóa thành công',
                'message' => "Đã xoá phòng $ma_phong_post thành công!",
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
            $err = addslashes($sql->error);
            $sql->close();
            $kiemtra->close();
            $conn->close();
            $_SESSION['flash'] = [
                'title' => 'Lỗi khi xoá phòng',
                'message' => $err,
                'color1' => '#e74c3c',
                'color2' => '#c0392b',
                'link' => 'phong_may.php'
            ];
            header('Location: notify.php'); exit;
        }
    } else {
        $kiemtra->close();
        $conn->close();
        $_SESSION['flash'] = [
            'title' => 'Không tìm thấy',
            'message' => "Không tìm thấy phòng có mã $ma_phong_post",
            'color1' => '#e67e22',
            'color2' => '#d35400',
            'link' => 'phong_may.php'
        ];
        header('Location: notify.php'); exit;
    }
} else {
    if ($ma_phong === '') {
        header("Location: phong_may.php");
        exit();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Xóa Phòng</title></head>
<body>
  <h2>Xác nhận Xóa Phòng <?= htmlspecialchars($ma_phong) ?></h2>
  <form method="POST" action="xoa_phong.php">
    <input type="hidden" name="ma_phong" value="<?= htmlspecialchars($ma_phong) ?>">
    <button type="submit">Xóa</button>
    <a href="phong_may.php">Hủy</a>
  </form>
</body>
</html>