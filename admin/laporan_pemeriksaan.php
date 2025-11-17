<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$laporan = $conn->query("
    SELECT pm.*, p.nama_pasien, p.no_pendaftaran, u.nama as nama_dokter
    FROM pemeriksaan pm
    JOIN pasien p ON pm.pasien_id = p.id
    LEFT JOIN users u ON pm.dokter_id = u.id
    ORDER BY pm.tanggal_periksa DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemeriksaan - Admin</title>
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
            <h2>🔍 Laporan Data Pemeriksaan</h2>
            
            <?php if ($laporan->num_rows > 0) { ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th>No. Pendaftaran</th>
                            <th>Dokter</th>
                            <th>Diagnosis</th>
                            <th>Tanggal Periksa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $laporan->fetch_assoc()) {
                            echo "
                            <tr>
                                <td>" . $row['nama_pasien'] . "</td>
                                <td>" . $row['no_pendaftaran'] . "</td>
                                <td>" . ($row['nama_dokter'] ?? '-') . "</td>
                                <td>" . substr($row['diagnosis'] ?? '-', 0, 50) . "...</td>
                                <td>" . date('d/m/Y H:i', strtotime($row['tanggal_periksa'] . ' ' . $row['jam_periksa'])) . "</td>
                                <td><span class='status-badge'>" . ucfirst($row['status']) . "</span></td>
                            </tr>
                            ";
                        }
                        ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class='kosong'>📭 Belum ada data pemeriksaan</div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
