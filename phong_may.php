<?php
include 'ket_noi.php';
session_start();

if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dang_nhap.php");
    exit();
}

$sql = "SELECT * FROM phong_may";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Thông tin Phòng Máy</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body, html {
      height:100%;
      background: url('anh_deka/sieu_nhan_gaoc.jpg') no-repeat center center/cover;
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:flex-start;
      padding:30px 15px;
      color:#222;
    }
    body::before {
      content:"";
      position:fixed; top:0; left:0; right:0; bottom:0;
      background: rgba(0,0,0,0.45);
      z-index:-1;
      backdrop-filter: blur(5px);
    }
    h1 {
      color:#ffd700;
      font-family:'Times New Roman', Times, serif;
      font-weight:700;
      font-size:3rem;
      text-shadow:2px 2px 6px rgba(0,0,0,0.7);
      margin-bottom:20px;
      text-align:center;
    }

    .top-actions {
      margin-bottom:15px;
      text-align:center;
    }

    .btn {
      padding:8px 18px;
      border-radius:25px;
      font-weight:600;
      font-size:0.9rem;
      border:none;
      box-shadow:0 3px 8px rgba(0,0,0,0.2);
      cursor:pointer;
      transition: all 0.3s ease;
      user-select:none;
      text-decoration:none;
      display:inline-flex;
      align-items:center;
      justify-content:center;
    }

    .btn-add, .btn-menu { background: linear-gradient(45deg,#2ecc71,#27ae60); color:white; }
    .btn-add:hover { transform:scale(1.05); box-shadow:0 5px 15px #27ae60; }

    .btn-edit { background: linear-gradient(45deg,#f1c40f,#f39c12); color:#222; }
    .btn-edit:hover { transform:scale(1.05); box-shadow:0 5px 15px #d68910; }

    .btn-delete { background: linear-gradient(45deg,#e74c3c,#c0392b); color:white; }
    .btn-delete:hover { transform:scale(1.05); box-shadow:0 5px 15px #c0392b; }

    table {
      width:100%;
      max-width:900px;
      border-collapse: separate;
      border-spacing:0;
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 8px 25px rgba(0,0,0,0.5);
      background: linear-gradient(135deg,#1f4068,#2980b9);
      color:white;
    }
    thead tr {
      background: linear-gradient(90deg,#f39c12,#f1c40f);
      color:#222;
      font-weight:700;
      font-size:1.05rem;
      text-align:center;
    }
    thead th { padding:16px 18px; border-right:1px solid #e2b01e; user-select:none; }
    thead th:last-child { border-right:none; }

    tbody tr { background: rgba(255,255,255,0.08); transition: background-color 0.3s ease; text-align:center; font-size:0.95rem; }
    tbody tr:nth-child(even) { background: rgba(255,255,255,0.12); }
    tbody tr:hover { background: rgba(255,255,255,0.25); cursor:pointer; }

    tbody td { padding:14px 18px; border-right:1px solid rgba(255,255,255,0.3); vertical-align:middle; }
    tbody td:last-child { border-right:none; }

    .btn-group { display:flex; justify-content:center; gap:10px; }

    @media (max-width:700px) {
      h1 { font-size:2rem; margin-bottom:20px; }
      tbody td, thead th { font-size:0.85rem; padding:10px 8px; }
      .btn { padding:5px 12px; font-size:0.8rem; }
    }
  </style>
</head>
<body>

  <h1>Thông tin Phòng Máy</h1>

  <div class="top-actions">
    <a href="them_phong.php" class="btn btn-add">➕ Thêm phòng</a>
    <a href="menu.php" class="btn btn-menu">Quay về Menu</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>Mã phòng</th>
        <th>Tên phòng</th>
        <th>Loại phòng</th>
        <th>Số lượng máy</th>
        <th>Trạng thái</th>
        <th>Vị trí</th>
        <th>Chức năng</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>".htmlspecialchars($row['ma_phong'])."</td>";
              echo "<td>".htmlspecialchars($row['ten_phong'])."</td>";
              echo "<td>".htmlspecialchars($row['loai_phong'])."</td>";
              echo "<td>".htmlspecialchars($row['so_luong'] ?? $row['so_luong_may'])."</td>";
              echo "<td>".htmlspecialchars($row['trang_thai'])."</td>";
              echo "<td>".htmlspecialchars($row['vi_tri'])."</td>";
              echo "<td>
                      <div class='btn-group'>
                        <a href='sua_phong.php?ma_phong=".urlencode($row['ma_phong'])."' class='btn btn-edit'>Sửa</a>
                        <a href='xoa_phong.php?ma_phong=".urlencode($row['ma_phong'])."' class='btn btn-delete' onclick='return confirm(\"Xóa phòng này?\")'>Xóa</a>
                      </div>
                    </td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='7' style='text-align:center;'>Không có dữ liệu phòng máy</td></tr>";
      }
      ?>
    </tbody>
  </table>

</body>
</html>