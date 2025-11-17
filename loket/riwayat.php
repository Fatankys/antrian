<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'petugas_loket') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$laporan = $conn->query("
    SELECT * FROM pasien 
    WHERE petugas_loket_id = " . $_SESSION['user_id'] . "
    ORDER BY tanggal_daftar DESC, jam_daftar DESC
    LIMIT 100
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Antrian - Loket</title>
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
        }
        
        .status-menunggu {
            background: #ffc107;
            color: #333;
        }
        
        .status-sedang_diperiksa {
            background: #007bff;
            color: white;
        }
        
        .status-selesai_diperiksa {
            background: #28a745;
            color: white;
        }
        
        .status-resep_diterima {
            background: #6f42c1;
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
            <h2>📊 Riwayat Antrian</h2>
            
            <div class="stats">
                <?php
                $total = $conn->query("SELECT COUNT(*) as total FROM pasien WHERE petugas_loket_id = " . $_SESSION['user_id'])->fetch_assoc()['total'];
                $menunggu = $conn->query("SELECT COUNT(*) as total FROM pasien WHERE petugas_loket_id = " . $_SESSION['user_id'] . " AND status = 'menunggu'")->fetch_assoc()['total'];
                $selesai = $conn->query("SELECT COUNT(*) as total FROM pasien WHERE petugas_loket_id = " . $_SESSION['user_id'] . " AND status IN ('selesai_diperiksa', 'resep_diterima')")->fetch_assoc()['total'];
                ?>
                <div class="stat-card">
                    <div class="number"><?php echo $total; ?></div>
                    <div class="label">Total Pasien</div>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="number"><?php echo $menunggu; ?></div>
                    <div class="label">Menunggu</div>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="number"><?php echo $selesai; ?></div>
                    <div class="label">Selesai</div>
                </div>
            </div>
            
            <?php if ($laporan->num_rows > 0) { ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No. Pendaftaran</th>
                            <th>Nama Pasien</th>
                            <th>No. Antrian</th>
                            <th>Tanggal & Jam Daftar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $laporan->fetch_assoc()) {
                            $status_class = 'status-' . str_replace(' ', '_', $row['status']);
                            echo "
                            <tr>
                                <td>" . $row['no_pendaftaran'] . "</td>
                                <td>" . $row['nama_pasien'] . "</td>
                                <td>" . str_pad($row['nomor_antrian'], 2, '0', STR_PAD_LEFT) . "</td>
                                <td>" . date('d/m/Y H:i', strtotime($row['tanggal_daftar'] . ' ' . $row['jam_daftar'])) . "</td>
                                <td><span class='status-badge " . $status_class . "'>" . ucfirst(str_replace('_', ' ', $row['status'])) . "</span></td>
                            </tr>
                            ";
                        }
                        ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class='kosong'>📭 Belum ada data antrian</div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
