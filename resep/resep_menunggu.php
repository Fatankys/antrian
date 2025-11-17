<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'petugas_resep') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$resep_menunggu = $conn->query("
    SELECT r.*, p.nama_pasien, p.nomor_antrian, p.no_pendaftaran, pm.diagnosis, pm.resep_obat as resep_dokter
    FROM resep r
    JOIN pasien p ON r.pasien_id = p.id
    JOIN pemeriksaan pm ON r.pemeriksaan_id = pm.id
    WHERE r.status = 'belum_diberikan'
    ORDER BY r.created_at ASC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Menunggu - Petugas Resep</title>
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
        
        .resep-list {
            display: grid;
            gap: 15px;
        }
        
        .resep-card {
            background: #f9f9f9;
            padding: 20px;
            border-left: 5px solid #ffc107;
            border-radius: 5px;
        }
        
        .resep-card h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 18px;
        }
        
        .resep-card p {
            margin-bottom: 8px;
            color: #666;
            font-size: 14px;
        }
        
        .resep-info {
            background: white;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 3px solid #667eea;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn-lihat {
            background: #007bff;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            flex: 1;
        }
        
        .btn-lihat:hover {
            background: #0056b3;
        }
        
        .btn-berikan {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            flex: 1;
        }
        
        .btn-berikan:hover {
            background: #218838;
        }
        
        .kosong {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }
        
        .modal.show {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            width: 100%;
        }
        
        .modal-content h3 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .modal-content p {
            margin-bottom: 15px;
            line-height: 1.6;
            color: #666;
        }
        
        .modal-content .field-label {
            font-weight: bold;
            color: #333;
            margin-top: 15px;
        }
        
        .btn-tutup {
            background: #999;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php">← Kembali</a>
        
        <div class="panel">
            <h2>⏳ Resep yang Menunggu Diberikan</h2>
            
            <?php if ($resep_menunggu->num_rows > 0) { ?>
                <div class="resep-list">
                    <?php
                    $no = 1;
                    while ($resep = $resep_menunggu->fetch_assoc()) {
                        echo "
                        <div class='resep-card'>
                            <h3>$no. " . $resep['nama_pasien'] . " (No. " . str_pad($resep['nomor_antrian'], 2, '0', STR_PAD_LEFT) . ")</h3>
                            <p>📋 No. Pendaftaran: " . $resep['no_pendaftaran'] . "</p>
                            <p>🕐 Dibuat: " . date('d/m/Y H:i', strtotime($resep['created_at'])) . "</p>
                            
                            <div class='resep-info'>
                                <strong>📝 Resep Obat:</strong><br>
                                " . nl2br($resep['resep_obat'] ?? '-') . "
                            </div>
                            
                            <div class='btn-group'>
                                <button class='btn-lihat' onclick='lihatDetail(\"" . htmlspecialchars($resep['diagnosis']) . "\", \"" . htmlspecialchars($resep['resep_obat']) . "\")'>👀 Lihat Detail</button>
                                <form method='POST' action='../api/update_status.php' style='flex: 1;'>
                                    <input type='hidden' name='resep_id' value='" . $resep['id'] . "'>
                                    <button type='submit' class='btn-berikan' style='width: 100%;'>✓ Berikan</button>
                                </form>
                            </div>
                        </div>
                        ";
                        $no++;
                    }
                    ?>
                </div>
            <?php } else { ?>
                <div class='kosong'>💊 Semua resep telah diberikan</div>
            <?php } ?>
        </div>
    </div>
    
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <h3>📋 Detail Resep</h3>
            <div class="field-label">Diagnosis:</div>
            <p id="diagnosisTeks"></p>
            <div class="field-label">Resep Obat:</div>
            <p id="resepTeks" style="background: #f5f5f5; padding: 10px; border-radius: 5px;"></p>
            <button class="btn-tutup" onclick="tutupModal()">Tutup</button>
        </div>
    </div>
    
    <script>
        function lihatDetail(diagnosis, resep) {
            document.getElementById('diagnosisTeks').textContent = diagnosis;
            document.getElementById('resepTeks').textContent = resep;
            document.getElementById('detailModal').classList.add('show');
        }
        
        function tutupModal() {
            document.getElementById('detailModal').classList.remove('show');
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target == modal) {
                modal.classList.remove('show');
            }
        }
    </script>
</body>
</html>
