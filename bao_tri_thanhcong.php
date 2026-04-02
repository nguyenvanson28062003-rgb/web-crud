<?php
require_once 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$ma_baotri     = trim($_POST['ma_baotri'] ?? '');
$ma_thietbi    = trim($_POST['ma_thietbi'] ?? '');
$ngay_baotri   = $_POST['ngay_baotri'] ?? '';
$chiphi        = $_POST['chiphi'] ?? '';
$noidung       = trim($_POST['noidung'] ?? '');
$nguoiphutrach = trim($_POST['nguoiphutrach'] ?? '');

function set_flash($data = []) {
    $_SESSION['flash'] = $data;
}

// Basic validation
if ($ma_baotri === '' || $ma_thietbi === '' || $ngay_baotri === '' || $noidung === '' || $nguoiphutrach === '') {
    set_flash([
        'title' => 'Lỗi dữ liệu',
        'message' => 'Vui lòng điền đầy đủ thông tin!',
        'color1' => '#e74c3c',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()',
        'link_text' => '← Quay lại'
    ]);
    header('Location: notify.php'); exit;
}

if (!is_numeric($chiphi) || (int)$chiphi < 0) {
    set_flash([
        'title' => 'Lỗi chi phí',
        'message' => 'Chi phí phải là số và >= 0!',
        'color1' => '#e74c3c',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()',
        'link_text' => '← Quay lại'
    ]);
    header('Location: notify.php'); exit;
}
$chiphi = (int)$chiphi;

// helper: kiểm tra bảng có tồn tại không
function table_exists($conn, $table) {
    $t = $conn->real_escape_string($table);
    $res = $conn->query("SHOW TABLES LIKE '$t'");
    return ($res && $res->num_rows > 0);
}

// xác định tên bảng thiết bị thực tế (thiet_bi hoặc phong_thietbi)
$device_table = null;
if (table_exists($conn, 'thiet_bi')) {
    $device_table = 'thiet_bi';
} elseif (table_exists($conn, 'phong_thietbi')) {
    $device_table = 'phong_thietbi';
} else {
    set_flash([
        'title' => 'Lỗi hệ thống',
        'message' => 'Bảng chứa thiết bị không tồn tại (thiet_bi / phong_thietbi).',
        'color1' => '#e74c3c',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()'
    ]);
    header('Location: notify.php'); exit;
}

// kiểm tra mã bảo trì đã tồn tại
$kiemtra = $conn->prepare("SELECT 1 FROM bao_tri WHERE ma_baotri = ?");
if (!$kiemtra) {
    set_flash([
        'title' => 'Lỗi hệ thống',
        'message' => 'Chuẩn bị kiểm tra thất bại: ' . htmlspecialchars($conn->error),
        'color1' => '#e74c3c',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()'
    ]);
    header('Location: notify.php'); exit;
}
$kiemtra->bind_param("s", $ma_baotri);
$kiemtra->execute();
$kiemtra->store_result();
if ($kiemtra->num_rows > 0) {
    $kiemtra->close();
    set_flash([
        'title' => 'Mã bảo trì đã tồn tại',
        'message' => "Mã " . htmlspecialchars($ma_baotri) . " đã tồn tại, vui lòng dùng mã khác!",
        'color1' => '#ff4e50',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()',
        'link_text' => '← Quay lại'
    ]);
    header('Location: notify.php'); exit;
}
$kiemtra->close();

// kiểm tra ma_thietbi tồn tại trong bảng thiết bị
$q_check_device = "SELECT 1 FROM `$device_table` WHERE ma_thietbi = ?";
$stmt_check_device = $conn->prepare($q_check_device);
if (!$stmt_check_device) {
    set_flash([
        'title' => 'Lỗi hệ thống',
        'message' => 'Chuẩn bị kiểm tra thiết bị thất bại: ' . htmlspecialchars($conn->error),
        'color1' => '#e74c3c',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()'
    ]);
    header('Location: notify.php'); exit;
}
$stmt_check_device->bind_param("s", $ma_thietbi);
$stmt_check_device->execute();
$stmt_check_device->store_result();
if ($stmt_check_device->num_rows === 0) {
    $stmt_check_device->close();
    set_flash([
        'title' => 'Thiết bị không tồn tại',
        'message' => 'Không tìm thấy mã thiết bị ' . htmlspecialchars($ma_thietbi) . '. Vui lòng kiểm tra lại.',
        'color1' => '#ff4e50',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()',
        'link_text' => '← Quay lại'
    ]);
    header('Location: notify.php'); exit;
}
$stmt_check_device->close();

// Insert với transaction
$conn->begin_transaction();

$stmt = $conn->prepare("INSERT INTO bao_tri (ma_baotri, ma_thietbi, ngay_baotri, chiphi, noidung, nguoiphutrach) VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    $conn->rollback();
    set_flash([
        'title' => 'Lỗi hệ thống',
        'message' => 'Chuẩn bị câu lệnh thất bại: ' . htmlspecialchars($conn->error),
        'color1' => '#e74c3c',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()'
    ]);
    header('Location: notify.php'); exit;
}
$stmt->bind_param("sssiss", $ma_baotri, $ma_thietbi, $ngay_baotri, $chiphi, $noidung, $nguoiphutrach);

if ($stmt->execute()) {
    $stmt->close();
    $conn->commit();
    $conn->close();
    set_flash([
        'title' => 'Thêm thành công',
        'message' => 'Thông tin bảo trì đã được thêm!',
        'color1' => '#1abc9c',
        'color2' => '#16a085',
        'link' => 'phong_baotri.php',
        'link_text' => '← Quay về danh sách',
        'auto_redirect' => true,
        'auto_url' => 'phong_baotri.php',
        'auto_seconds' => 2
    ]);
    header('Location: notify.php'); exit;
} else {
    $err = htmlspecialchars($stmt->error);
    $stmt->close();
    $conn->rollback();
    $conn->close();
    set_flash([
        'title' => 'Lỗi khi thêm dữ liệu',
        'message' => $err,
        'color1' => '#e74c3c',
        'color2' => '#c0392b',
        'link' => 'javascript:history.back()'
    ]);
    header('Location: notify.php'); exit;
}
