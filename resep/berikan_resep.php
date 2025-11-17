<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'petugas_resep') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resep_id = $_POST['resep_id'];
    $petugas_id = $_SESSION['user_id'];
    
    $query = "UPDATE resep SET status = 'sudah_diberikan', petugas_resep_id = $petugas_id, tanggal_resep = CURDATE(), jam_resep = CURTIME() WHERE id = $resep_id";
    
    if ($conn->query($query)) {
        // Get pasien id to update status
        $resep_data = $conn->query("SELECT pasien_id FROM resep WHERE id = $resep_id")->fetch_assoc();
        $conn->query("UPDATE pasien SET status = 'resep_diterima' WHERE id = " . $resep_data['pasien_id']);
        
        $message = "✓ Resep berhasil diberikan kepada pasien!";
    } else {
        $message = "✗ Error: " . $conn->error;
    }
}

$resep_menunggu = $conn->query("
    SELECT r.*, p.nama_pasien, p.nomor_antrian, pm.diagnosis, pm.resep_obat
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
    <title>Berikan Resep - Petugas Resep</title>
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
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        
        .success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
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
        
        .btn-berikan {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-berikan:hover {
            background: #218838;
        }
        
        .btn-lihat {
            background: #007bff;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-lihat:hover {
            background: #0056b3;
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
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        .modal-content .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn-tutup {
            flex: 1;
            background: #999;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php">← Kembali</a>
        
        <div class="panel">
            <h2>💊 Berikan Resep ke Pasien</h2>
            
            <?php if($message) {
                $type = strpos($message, '✓') === 0 ? 'success' : 'error';
                echo "<div class='message $type'>$message</div>";
            } ?>
            
            <?php if ($resep_menunggu->num_rows > 0) { ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pasien</th>
                            <th>No. Antrian</th>
                            <th>Resep</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($resep = $resep_menunggu->fetch_assoc()) {
                            echo "
                            <tr>
                                <td>$no</td>
                                <td>" . $resep['nama_pasien'] . "</td>
                                <td>" . str_pad($resep['nomor_antrian'], 2, '0', STR_PAD_LEFT) . "</td>
                                <td>
                                    <button class='btn-lihat' onclick='lihatResep(\"" . htmlspecialchars($resep['resep_obat']) . "\", \"" . htmlspecialchars($resep['diagnosis']) . "\")'>
                                        👀 Lihat
                                    </button>
                                </td>
                                <td>
                                    <form method='POST' style='display:inline;'>
                                        <input type='hidden' name='resep_id' value='" . $resep['id'] . "'>
                                        <button type='submit' class='btn-berikan'>✓ Berikan</button>
                                    </form>
                                </td>
                            </tr>
                            ";
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class='kosong'>💊 Tidak ada resep yang menunggu</div>
            <?php } ?>
        </div>
    </div>
    
    <div id="resepModal" class="modal">
        <div class="modal-content">
            <h3>📋 Detail Resep</h3>
            <p><strong>Diagnosis:</strong></p>
            <p id="diagnosisTeks"></p>
            <p><strong>Resep Obat:</strong></p>
            <p id="resepTeks" style="background: #f5f5f5; padding: 10px; border-radius: 5px;"></p>
            <div class="btn-group">
                <button class="btn-tutup" onclick="tutupModal()">Tutup</button>
            </div>
        </div>
    </div>
    
    <script>
        function lihatResep(resep, diagnosis) {
            document.getElementById('resepTeks').textContent = resep;
            document.getElementById('diagnosisTeks').textContent = diagnosis;
            document.getElementById('resepModal').classList.add('show');
        }
        
        function tutupModal() {
            document.getElementById('resepModal').classList.remove('show');
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('resepModal');
            if (event.target == modal) {
                modal.classList.remove('show');
            }
        }
    </script>
</body>
</html>
