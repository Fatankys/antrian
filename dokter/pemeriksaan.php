<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dokter') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pasien_id = $_POST['pasien_id'];
    $keluhan = $_POST['keluhan'];
    $diagnosis = $_POST['diagnosis'];
    $resep_obat = $_POST['resep_obat'];
    $dokter_id = $_SESSION['user_id'];
    
    // Insert ke tabel pemeriksaan
    $insert_periksa = "INSERT INTO pemeriksaan (pasien_id, dokter_id, keluhan, diagnosis, resep_obat, tanggal_periksa, jam_periksa, status) 
                       VALUES ($pasien_id, $dokter_id, '$keluhan', '$diagnosis', '$resep_obat', CURDATE(), CURTIME(), 'selesai')";
    
    if ($conn->query($insert_periksa)) {
        $pemeriksaan_id = $conn->insert_id;
        
        // Insert ke tabel resep
        $insert_resep = "INSERT INTO resep (pemeriksaan_id, pasien_id, resep_obat, petugas_resep_id, tanggal_resep, jam_resep, status) 
                         VALUES ($pemeriksaan_id, $pasien_id, '$resep_obat', $dokter_id, CURDATE(), CURTIME(), 'belum_diberikan')";
        
        if ($conn->query($insert_resep)) {
            // Update status pasien
            $conn->query("UPDATE pasien SET status = 'selesai_diperiksa' WHERE id = $pasien_id");
            
            $message = "✓ Pemeriksaan berhasil disimpan!";
        } else {
            $message = "✗ Error Resep: " . $conn->error;
        }
    } else {
        $message = "✗ Error: " . $conn->error;
    }
}

$pasien_sedang_diperiksa = $conn->query("SELECT * FROM pasien WHERE status = 'sedang_diperiksa' LIMIT 1");
$pasien = $pasien_sedang_diperiksa->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Periksa Pasien - Dokter</title>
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
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .header a {
            color: #667eea;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .header h2 {
            color: #333;
            margin-top: 15px;
            margin-bottom: 20px;
        }
        
        .pasien-info {
            background: #e7f3ff;
            padding: 15px;
            border-left: 4px solid #667eea;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }
        
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
        }
        
        .btn:hover {
            background: #5568d3;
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
        
        .error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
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
        <h2>🩺 Periksa Pasien</h2>
        
        <?php if($message) {
            $type = strpos($message, '✓') === 0 ? 'success' : 'error';
            echo "<div class='message $type'>$message</div>";
        } ?>
        
        <?php if ($pasien) { ?>
            <div class="pasien-info">
                <strong>Pasien:</strong> <?php echo $pasien['nama_pasien']; ?> (No. <?php echo str_pad($pasien['nomor_antrian'], 2, '0', STR_PAD_LEFT); ?>)
            </div>
            
            <form method="POST">
                <input type="hidden" name="pasien_id" value="<?php echo $pasien['id']; ?>">
                
                <div class="form-group">
                    <label for="keluhan">Keluhan Pasien *</label>
                    <textarea id="keluhan" name="keluhan" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="diagnosis">Diagnosis *</label>
                    <textarea id="diagnosis" name="diagnosis" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="resep_obat">Resep Obat *</label>
                    <textarea id="resep_obat" name="resep_obat" placeholder="Contoh: Paracetamol 500mg x 2 hari, Madu 3x sehari" required></textarea>
                </div>
                
                <button type="submit" class="btn">✓ Selesai Periksa & Berikan Resep</button>
            </form>
        <?php } else { ?>
            <div class="kosong">👨‍⚕️ Tidak ada pasien yang sedang diperiksa</div>
        <?php } ?>
    </div>
</body>
</html>
