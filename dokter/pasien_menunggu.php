<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dokter') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$pasien_list = $conn->query("
    SELECT p.*, u.nama as nama_dokter 
    FROM pasien p
    LEFT JOIN users u ON p.id = p.id
    WHERE p.status IN ('menunggu', 'sedang_diperiksa')
    AND tanggal_daftar = CURDATE()
    ORDER BY p.nomor_antrian ASC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasien Menunggu - Dokter</title>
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
            max-width: 900px;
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
        }
        
        .panel h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .pasien-list {
            display: grid;
            gap: 15px;
        }
        
        .pasien-card {
            background: #f9f9f9;
            padding: 20px;
            border-left: 5px solid #667eea;
            border-radius: 5px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: center;
        }
        
        .pasien-info h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 18px;
        }
        
        .pasien-info p {
            margin-bottom: 5px;
            color: #666;
            font-size: 14px;
        }
        
        .pasien-antrian {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            padding: 15px;
            background: white;
            border-radius: 5px;
            min-width: 100px;
        }
        
        .btn-periksa {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-periksa:hover {
            background: #218838;
        }
        
        .kosong {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
            background: #ffc107;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php">← Kembali</a>
        
        <div class="panel">
            <h2>⏳ Pasien yang Menunggu Diperiksa</h2>
            
            <?php if ($pasien_list->num_rows > 0) { ?>
                <div class="pasien-list">
                    <?php
                    while ($pasien = $pasien_list->fetch_assoc()) {
                        echo "
                        <div class='pasien-card'>
                            <div class='pasien-info'>
                                <h3>" . $pasien['nama_pasien'] . "</h3>
                                <p>📞 " . ($pasien['no_hp'] ?? '-') . "</p>
                                <p>📍 " . substr($pasien['alamat'] ?? '-', 0, 50) . "</p>
                                <p>🕐 Daftar: " . date('H:i', strtotime($pasien['jam_daftar'])) . "</p>
                                <p><span class='status-badge'>" . ucfirst(str_replace('_', ' ', $pasien['status'])) . "</span></p>
                            </div>
                            <div>
                                <div class='pasien-antrian'>" . str_pad($pasien['nomor_antrian'], 2, '0', STR_PAD_LEFT) . "</div>
                            </div>
                        </div>
                        ";
                    }
                    ?>
                </div>
            <?php } else { ?>
                <div class='kosong'>👨‍⚕️ Semua pasien telah diperiksa</div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
