<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$laporan = $conn->query("
    SELECT u.id, u.nama, u.username, u.role, u.status,
           COUNT(p.id) as total_pasien,
           SUM(CASE WHEN p.status = 'selesai_diperiksa' THEN 1 ELSE 0 END) as pasien_selesai
    FROM users u
    LEFT JOIN pasien p ON u.id = p.petugas_loket_id AND p.tanggal_daftar = CURDATE()
    WHERE u.role = 'petugas_loket'
    GROUP BY u.id
    ORDER BY u.nama ASC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Petugas - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header a {
            color: #667eea;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .panel {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .panel h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            overflow-x: auto;
        }
        
        .table th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        .table td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        
        .table tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #28a745;
            color: white;
        }
        
        .status-nonaktif {
            background: #dc3545;
        }
        
        .progress-bar {
            background: #e9ecef;
            border-radius: 10px;
            height: 20px;
            overflow: hidden;
        }
        
        .progress-fill {
            background: linear-gradient(90deg, #667eea, #764ba2);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }
        
        .kosong {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php">← Kembali</a>
        
        <div class="panel">
            <h2>👨‍💼 Laporan Performa Petugas Loket</h2>
            
            <?php if ($laporan->num_rows > 0) { ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Petugas</th>
                            <th>Username</th>
                            <th>Total Pasien Hari Ini</th>
                            <th>Pasien Selesai</th>
                            <th>Progress</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $laporan->fetch_assoc()) {
                            $total = $row['total_pasien'] ?? 0;
                            $selesai = $row['pasien_selesai'] ?? 0;
                            $progress = $total > 0 ? round(($selesai / $total) * 100) : 0;
                            $status_class = $row['status'] == 'aktif' ? '' : 'status-nonaktif';
                            
                            echo "
                            <tr>
                                <td>" . $row['nama'] . "</td>
                                <td>" . $row['username'] . "</td>
                                <td>" . $total . "</td>
                                <td>" . $selesai . "</td>
                                <td>
                                    <div class='progress-bar'>
                                        <div class='progress-fill' style='width: " . $progress . "%'>
                                            " . $progress . "%
                                        </div>
                                    </div>
                                </td>
                                <td><span class='status-badge " . $status_class . "'>" . ucfirst($row['status']) . "</span></td>
                            </tr>
                            ";
                        }
                        ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class='kosong'>📭 Belum ada data petugas</div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
