<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$laporan = $conn->query("
    SELECT p.*, u.nama as nama_petugas
    FROM pasien p
    LEFT JOIN users u ON p.petugas_loket_id = u.id
    ORDER BY p.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pasien - Admin</title>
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
        
        .status-menunggu {
            background: #ffc107;
            color: #333;
        }
        
        .status-diperiksa {
            background: #007bff;
            color: white;
        }
        
        .status-selesai {
            background: #28a745;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php">← Kembali</a>
        
        <div class="panel">
            <h2>👥 Laporan Data Pasien</h2>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Pendaftaran</th>
                        <th>Nama Pasien</th>
                        <th>No. HP</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Petugas Loket</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($laporan->num_rows > 0) {
                        while ($row = $laporan->fetch_assoc()) {
                            $status_class = 'status-' . str_replace('_', '', $row['status']);
                            echo "
                            <tr>
                                <td>" . $row['no_pendaftaran'] . "</td>
                                <td>" . $row['nama_pasien'] . "</td>
                                <td>" . $row['no_hp'] . "</td>
                                <td>" . date('d/m/Y H:i', strtotime($row['tanggal_daftar'] . ' ' . $row['jam_daftar'])) . "</td>
                                <td><span class='status-badge " . $status_class . "'>" . ucfirst(str_replace('_', ' ', $row['status'])) . "</span></td>
                                <td>" . ($row['nama_petugas'] ?? '-') . "</td>
                            </tr>
                            ";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data pasien</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
