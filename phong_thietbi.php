<?php 
include 'ket_noi.php';
session_start();

if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$sql = "SELECT * FROM thiet_bi";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Thông tin phòng thiết bị</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body {
      min-height: 100vh;
      background: url('anh_deka/untra.jpg') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 30px 15px;
      color: white;
      position: relative;
    }
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.45);
      z-index: -1;
      backdrop-filter: blur(5px);
    }
    h1 {
      margin-bottom: 20px;
      text-align: center;
      font-size: 2.5rem;
      color: #ffd700;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
    }
    .top-buttons {
      width: 90%;
      max-width: 900px;
      display: flex;
      justify-content: space-between;
      margin-bottom: 15px;
    }
    .btn {
      padding: 8px 16px;
      border-radius: 25px;
      font-weight: 600;
      font-size: 0.9rem;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .btn-add { background: #2ecc71; color: white; }
    .btn-add:hover { background: #27ae60; transform: scale(1.05); }
    .btn-menu { background: #3498db; color: white; }
    .btn-menu:hover { background: #2980b9; transform: scale(1.05); }
    table {
      width: 90%;
      max-width: 900px;
      border-collapse: collapse;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0,0,0,0.5);
      background: rgba(255,255,255,0.1);
      color: white;
      margin-bottom: 30px;
    }
    thead { background: rgba(255,255,255,0.3); }
    th, td { padding: 15px 12px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); }
    th { font-weight: 600; }
    tr:hover { background: rgba(255,255,255,0.15); }
    .btn-group { display: flex; justify-content: center; gap: 8px; }
    .btn-edit { background: #ffc107; color: #212529; }
    .btn-edit:hover { background: #d39e00; color: white; transform: scale(1.05); }
    .btn-delete { background: #dc3545; color: white; }
    .btn-delete:hover { background: #a71d2a; transform: scale(1.05); }
  </style>
</head>
<body>
  <h1>Thông tin phòng thiết bị</h1>
  <div class="top-buttons">
    <a href="them_thietbi.php" class="btn btn-add">Thêm thiết bị</a>
    <a href="menu.php" class="btn btn-menu">Quay về Menu</a>
  </div>
  <table>
    <thead>
      <tr>
        <th>Mã thiết bị</th>
        <th>Tên thiết bị</th>
        <th>Loại thiết bị</th>
        <th>Ngày cấp</th>
        <th>Tình trạng</th>
        <th>Giá tiền</th>
        <th>Mã phòng</th>
        <th>Chức năng</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($row['ma_thiet_bi'] ?? $row['ma_thietbi']) . "</td>";
              echo "<td>" . htmlspecialchars($row['ten_thiet_bi'] ?? $row['ten_thietbi']) . "</td>";
              echo "<td>" . htmlspecialchars($row['loai_thiet_bi'] ?? $row['loai_thietbi']) . "</td>";
              echo "<td>" . (!empty($row['ngay_cap']) ? date('d/m/Y', strtotime($row['ngay_cap'])) : '') . "</td>";
              echo "<td>" . htmlspecialchars($row['tinh_trang']) . "</td>";
              echo "<td>" . (isset($row['gia_tien']) ? number_format($row['gia_tien'], 0, ',', '.') : '') . "</td>";
              echo "<td>" . htmlspecialchars($row['ma_phong']) . "</td>";
              echo "<td>
                      <div class='btn-group'>
                        <a href='sua_thietbi.php?id=" . urlencode($row['ma_thiet_bi'] ?? $row['ma_thietbi']) . "' class='btn btn-edit'>Sửa</a>
                        <a href='xoa_thietbi.php?ma_thietbi=" . urlencode($row['ma_thiet_bi'] ?? $row['ma_thietbi']) . "' class='btn btn-delete' onclick='return confirm(\"Xóa thiết bị này?\")'>Xóa</a>
                      </div>
                    </td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='8'>Chưa có dữ liệu thiết bị</td></tr>";
      }
      ?>
    </tbody>
  </table>
</body>
</html>