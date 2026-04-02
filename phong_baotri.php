<?php
include 'ket_noi.php';
session_start();
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$sql = "SELECT * FROM bao_tri";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Thông tin bảo trì</title>
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body, html {
      height: 100%;
      background: url('anh_deka/riuki.jpg') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding: 30px 15px;
      color: #fff;
    }
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.45);
      z-index: -1;
      backdrop-filter: blur(5px);
    }

    h1 {
      color: #e0b0ff;
      font-family: 'Times New Roman', Times, serif;
      font-weight: 700;
      font-size: 3rem;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
      margin-bottom: 20px;
      text-align: center;
    }

    .top-actions {
      margin-bottom: 25px;
      display: flex;
      justify-content: center;
      gap: 20px;
    }

    .btn {
      padding: 10px 18px;
      border-radius: 25px;
      border: none;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      transition: 0.3s ease;
      color: white;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .btn-add {
      background: #27ae60;
    }
    .btn-add:hover { background: #1e8449; transform: scale(1.05); }

    .btn-edit {
      background: #f39c12;
      color: #222;
    }
    .btn-edit:hover { background: #d68910; transform: scale(1.05); }

    .btn-delete {
      background: #c0392b;
    }
    .btn-delete:hover { background: #8e281f; transform: scale(1.05); }

    .btn-back {
      background: #007bff;
    }
    .btn-back:hover { background: #0056b3; transform: scale(1.05); }

    table {
      width: 100%;
      max-width: 900px;
      border-collapse: collapse;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0,0,0,0.5);
      background: linear-gradient(135deg, #5D3A9B, #357ABD);
    }

    thead tr {
      background: linear-gradient(90deg, #E67E22, #D35400);
      color: #fff;
      font-weight: 700;
      text-align: center;
    }

    thead th, tbody td {
      padding: 15px;
      border-bottom: 1px solid rgba(255,255,255,0.2);
      text-align: center;
    }

    tbody tr:nth-child(even) {
      background: rgba(255,255,255,0.1);
    }

    tbody tr:hover {
      background: rgba(255,255,255,0.3);
    }

    .btn-group {
      display: flex;
      justify-content: center;
      gap: 10px;
    }

    @media (max-width: 700px) {
      h1 { font-size: 2rem; }
      thead th, tbody td { padding: 10px; font-size: 0.9rem; }
      .btn { padding: 8px 12px; font-size: 0.85rem; }
    }
  </style>
</head>
<body>

  <h1>Thông tin bảo trì</h1>

  <div class="top-actions">
    <a href="them_baotri.php" class="btn btn-add">➕ Thêm mới</a>
    <a href="menu.php" class="btn btn-back">⬅ Quay lại Menu</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>Mã bảo trì</th>
        <th>Mã thiết bị</th>
        <th>Ngày bảo trì</th>
        <th>Nội dung</th>
        <th>Chi phí</th>
        <th>Người phụ trách</th>
        <th>Chức năng</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($row['ma_baotri']) . "</td>";
              echo "<td>" . htmlspecialchars($row['ma_thietbi']) . "</td>";
              echo "<td>" . htmlspecialchars($row['ngay_baotri']) . "</td>";
              $nd = $row['noidung'] ?? ($row['noi_dung'] ?? '');
              echo "<td>" . htmlspecialchars($nd) . "</td>";
              $cp = $row['chiphi'] ?? ($row['chi_phi'] ?? 0);
              echo "<td>" . htmlspecialchars($cp) . "</td>";
              $np = $row['nguoiphutrach'] ?? ($row['nguoi_phu_trach'] ?? '');
              echo "<td>" . htmlspecialchars($np) . "</td>";
              echo "<td>
                      <div class='btn-group'>
                        <a href='sua_baotri.php?ma_baotri=" . urlencode($row['ma_baotri']) . "' class='btn btn-edit'>✏️ Sửa</a>
                        <a href='xoa_baotri.php?ma_baotri=" . urlencode($row['ma_baotri']) . "' class='btn btn-delete' onclick='return confirm(\"Bạn có chắc muốn xóa bản ghi này không?\")'>🗑 Xóa</a>
                      </div>
                    </td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='7' style='text-align:center;'>Không có dữ liệu bảo trì</td></tr>";
      }
      ?>
    </tbody>
  </table>

</body>
</html>