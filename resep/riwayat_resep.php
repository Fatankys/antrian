<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'petugas_resep') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$riwayat = $conn->query("
    SELECT r.*, p.nama_pasien, p.no_pendaftaran, p.nomor_antrian, u.nama as nama_petugas
    FROM resep r
    JOIN pasien p ON r.pasien_id = p.id
    LEFT JOIN users u ON r.petugas_resep_id = u.id
    WHERE r.petugas_resep_id = " . $_SESSION['user_id'] . "
    ORDER BY r.tanggal_resep DESC, r.jam_resep DESC
    LIMIT 100
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Resep - Petugas Resep</title>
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
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-card .label {
            font-size: 14px;
            opacity: 0.9;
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
            <h2>📊 Riwayat Resep yang Diberikan</h2>
            
            <div class="stats">
                <?php
                $total = $conn->query("SELECT COUNT(*) as total FROM resep WHERE petugas_resep_id = " . $_SESSION['user_id'])->fetch_assoc()['total'];
                $today = $conn->query("SELECT COUNT(*) as total FROM resep WHERE petugas_resep_id = " . $_SESSION['user_id'] . " AND tanggal_resep = CURDATE()")->fetch_assoc()['total'];
                ?>
                <div class="stat-card">
                    <div class="number"><?php echo $total; ?></div>
                    <div class="label">Total Resep</div>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="number"><?php echo $today; ?></div>
                    <div class="label">Hari Ini</div>
                </div>
            </div>
            
            <?php if ($riwayat->num_rows > 0) { ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th>No. Pendaftaran</th>
                            <th>No. Antrian</th>
                            <th>Resep Obat</th>
                            <th>Tanggal Diberikan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $riwayat->fetch_assoc()) {
                            echo "
                            <tr>
                                <td>" . $row['nama_pasien'] . "</td>
                                <td>" . $row['no_pendaftaran'] . "</td>
                                <td>" . str_pad($row['nomor_antrian'], 2, '0', STR_PAD_LEFT) . "</td>
                                <td>" . substr($row['resep_obat'] ?? '-', 0, 40) . "</td>
                                <td>" . ($row['tanggal_resep'] ? date('d/m/Y H:i', strtotime($row['tanggal_resep'] . ' ' . $row['jam_resep'])) : '-') . "</td>
                                <td><span class='status-badge'>" . ucfirst(str_replace('_', ' ', $row['status'])) . "</span></td>
                            </tr>
                            ";
                        }
                        ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class='kosong'>💊 Belum ada riwayat resep</div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
