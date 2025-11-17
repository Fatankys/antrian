<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$laporan = $conn->query("
    SELECT r.*, p.nama_pasien, p.no_pendaftaran, u.nama as nama_petugas
    FROM resep r
    JOIN pasien p ON r.pasien_id = p.id
    LEFT JOIN users u ON r.petugas_resep_id = u.id
    ORDER BY r.tanggal_resep DESC, r.jam_resep DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Resep - Admin</title>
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
        }
        
        .status-belum {
            background: #ffc107;
            color: #333;
        }
        
        .status-sudah {
            background: #28a745;
            color: white;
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
            <h2>💊 Laporan Data Resep</h2>
            
            <?php if ($laporan->num_rows > 0) { ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th>No. Pendaftaran</th>
                            <th>Resep Obat</th>
                            <th>Petugas Resep</th>
                            <th>Tanggal Resep</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $laporan->fetch_assoc()) {
                            $status_class = $row['status'] == 'sudah_diberikan' ? 'status-sudah' : 'status-belum';
                            echo "
                            <tr>
                                <td>" . $row['nama_pasien'] . "</td>
                                <td>" . $row['no_pendaftaran'] . "</td>
                                <td>" . substr($row['resep_obat'] ?? '-', 0, 40) . "</td>
                                <td>" . ($row['nama_petugas'] ?? '-') . "</td>
                                <td>" . ($row['tanggal_resep'] ? date('d/m/Y', strtotime($row['tanggal_resep'])) : '-') . "</td>
                                <td><span class='status-badge " . $status_class . "'>" . ucfirst(str_replace('_', ' ', $row['status'])) . "</span></td>
                            </tr>
                            ";
                        }
                        ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class='kosong'>📭 Belum ada data resep</div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
