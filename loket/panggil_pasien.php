<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'petugas_loket') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$pasien_menunggu = $conn->query("SELECT * FROM pasien WHERE status = 'menunggu' AND tanggal_daftar = CURDATE() ORDER BY nomor_antrian ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Panggil Pasien - Loket</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header a {
            color: white;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 5px;
        }
        
        .panel {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
        }
        
        .panel h2 {
            color: #667eea;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .antrian-list {
            display: grid;
            gap: 10px;
        }
        
        .antrian-item {
            background: #f9f9f9;
            padding: 15px;
            border-left: 5px solid #667eea;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .antrian-info {
            flex: 1;
        }
        
        .antrian-info .no {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        
        .antrian-info .nama {
            font-size: 16px;
            color: #333;
            margin-top: 5px;
        }
        
        .btn-panggil {
            background: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
        }
        
        .btn-panggil:hover {
            background: #218838;
        }
        
        .btn-skip {
            background: #ffc107;
            color: #333;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }
        
        .btn-skip:hover {
            background: #e0a800;
        }
        
        .kosong {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .display-info {
            text-align: center;
            background: #f0f0f0;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .display-info .label {
            font-size: 14px;
            color: #666;
        }
        
        .display-info .display-nomor {
            font-size: 80px;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
        }
        
        .display-info .display-nama {
            font-size: 32px;
            color: #333;
        }
        
        /* Add repeat call control styles */
        .repeat-control {
            display: none;
            background: #e8f4f8;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 2px solid #667eea;
        }
        
        .repeat-control.active {
            display: block;
        }
        
        .repeat-control-group {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .repeat-control-group label {
            font-weight: bold;
            color: #333;
        }
        
        .repeat-control-group input {
            padding: 8px;
            border: 1px solid #667eea;
            border-radius: 5px;
            width: 80px;
            text-align: center;
        }
        
        .btn-repeat-start {
            background: #0056b3;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-repeat-start:hover {
            background: #003d82;
        }
        
        .btn-repeat-stop {
            background: #dc3545;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            display: none;
        }
        
        .btn-repeat-stop.active {
            display: inline-block;
        }
        
        .btn-repeat-stop:hover {
            background: #c82333;
        }
        
        .repeat-status {
            background: white;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            color: #0056b3;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php">← Kembali</a>
        
        <div class="panel">
            <h2>📢 Panggil Pasien</h2>
            
            <!-- Add repeat call control section -->
            <div class="repeat-control" id="repeat-control">
                <div class="repeat-control-group">
                    <label>Panggilan Berulang:</label>
                    <label for="repeat-count">Jumlah:</label>
                    <input type="number" id="repeat-count" min="1" max="10" value="3">
                    <label for="repeat-interval">Interval (detik):</label>
                    <input type="number" id="repeat-interval" min="2" max="60" value="5">
                    <button class="btn-repeat-start" onclick="startRepeatCall()">▶ Mulai</button>
                    <button class="btn-repeat-stop" id="btn-stop" onclick="stopRepeatCall()">⏹ Hentikan</button>
                    <div class="repeat-status" id="repeat-status"></div>
                </div>
            </div>
            
            <div class="display-info" id="display-area">
                <div class="label">Nomor Antrian</div>
                <div class="display-nomor" id="display-nomor">--</div>
                <div class="display-nama" id="display-nama"></div>
            </div>
            
            <div class="antrian-list">
                <?php
                if ($pasien_menunggu->num_rows > 0) {
                    while ($pasien = $pasien_menunggu->fetch_assoc()) {
                        echo "
                        <div class='antrian-item'>
                            <div class='antrian-info'>
                                <div class='no'>No. " . str_pad($pasien['nomor_antrian'], 2, '0', STR_PAD_LEFT) . "</div>
                                <div class='nama'>" . $pasien['nama_pasien'] . "</div>
                            </div>
                            <div>
                                <button class='btn-panggil' onclick='setupRepeatCall(" . $pasien['nomor_antrian'] . ", \"" . $pasien['nama_pasien'] . "\", " . $pasien['id'] . ")'>
                                    🔊 Panggil
                                </button>
                                <button class='btn-skip' onclick='skipPasien(" . $pasien['id'] . ")'>Skip</button>
                            </div>
                        </div>
                        ";
                    }
                } else {
                    echo "<div class='kosong'>📭 Tidak ada pasien yang menunggu</div>";
                }
                ?>
            </div>
        </div>
    </div>
    
    <script>
        let currentPasienId = null;
        let currentNomor = null;
        let currentNama = null;
        let repeatCount = 0;
        let repeatInterval = 0;
        let currentRepeat = 0;
        let repeatTimeoutId = null;
        let isRepeating = false;

        function setupRepeatCall(nomor, nama, pasien_id) {
            currentPasienId = pasien_id;
            currentNomor = nomor;
            currentNama = nama;
            
            // Show repeat control
            document.getElementById('repeat-control').classList.add('active');
            
            // Set default values
            repeatCount = parseInt(document.getElementById('repeat-count').value);
            repeatInterval = parseInt(document.getElementById('repeat-interval').value);
            
            // Display info
            displayPasien(nomor, nama);
        }

        function displayPasien(nomor, nama) {
            document.getElementById('display-nomor').textContent = String(nomor).padStart(2, '0');
            document.getElementById('display-nama').textContent = nama;
            
            // Text to speech
            const text = "Nomor " + nomor + ", " + nama;
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID';
            utterance.rate = 0.8;
            
            window.speechSynthesis.speak(utterance);
        }

        function startRepeatCall() {
            if (!currentPasienId) {
                alert('Pilih pasien terlebih dahulu!');
                return;
            }
            
            if (isRepeating) {
                alert('Panggilan berulang sudah berjalan!');
                return;
            }
            
            repeatCount = parseInt(document.getElementById('repeat-count').value);
            repeatInterval = parseInt(document.getElementById('repeat-interval').value);
            
            if (repeatCount < 1 || repeatInterval < 2) {
                alert('Jumlah dan interval harus valid!');
                return;
            }
            
            isRepeating = true;
            currentRepeat = 0;
            
            // Update button states
            document.querySelector('.btn-repeat-start').disabled = true;
            document.getElementById('btn-stop').classList.add('active');
            
            // Start repeat call
            executeRepeatCall();
        }

        function executeRepeatCall() {
            if (currentRepeat < repeatCount) {
                currentRepeat++;
                
                // Update status
                document.getElementById('repeat-status').textContent = 
                    'Panggilan ke: ' + currentRepeat + ' dari ' + repeatCount;
                
                // Call patient
                displayPasien(currentNomor, currentNama);
                
                // Schedule next call
                if (currentRepeat < repeatCount) {
                    repeatTimeoutId = setTimeout(executeRepeatCall, repeatInterval * 1000);
                } else {
                    // Final call to backend to update status
                    fetch('../api/update_status.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: 'pasien_id=' + currentPasienId + '&status=sedang_diperiksa'
                    }).then(() => {
                        stopRepeatCall();
                        setTimeout(() => location.reload(), 2000);
                    });
                }
            }
        }

        function stopRepeatCall() {
            isRepeating = false;
            
            if (repeatTimeoutId) {
                clearTimeout(repeatTimeoutId);
            }
            
            // Update button states
            document.querySelector('.btn-repeat-start').disabled = false;
            document.getElementById('btn-stop').classList.remove('active');
            
            // Clear status
            document.getElementById('repeat-status').textContent = '';
            
            // Reload after a short delay
            setTimeout(() => location.reload(), 1000);
        }

        // Original single call function
        function panggilPasien(nomor, nama, pasien_id) {
            displayPasien(nomor, nama);
            
            fetch('../api/update_status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'pasien_id=' + pasien_id + '&status=sedang_diperiksa'
            }).then(() => {
                setTimeout(() => location.reload(), 3000);
            });
        }
        
        function skipPasien(pasien_id) {
            alert('Pasien di-skip, akan dipanggil ulang kemudian');
        }
    </script>
</body>
</html>
