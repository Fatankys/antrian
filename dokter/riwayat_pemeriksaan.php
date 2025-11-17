<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dokter') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';

$riwayat = $conn->query("
    SELECT pm.*, p.nama_pasien, p.no_pendaftaran, p.nomor_antrian
    FROM pemeriksaan pm
    JOIN pasien p ON pm.pasien_id = p.id
    WHERE pm.dokter_id = " . $_SESSION['user_id'] . "
    ORDER BY pm.tanggal_periksa DESC, pm.jam_periksa DESC
    LIMIT 100
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemeriksaan - Dokter</title>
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
        
        .btn-detail {
            background: #007bff;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .btn-detail:hover {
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
            max-width: 600px;
            width: 100%;
            max-height: 80vh;
            overflow-y: auto;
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
        
        .btn-tutup:hover {
            background: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php">← Kembali</a>
        
        <div class="panel">
            <h2>📋 Riwayat Pemeriksaan</h2>
            
            <?php if ($riwayat->num_rows > 0) { ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th>No. Pendaftaran</th>
                            <th>Tanggal Periksa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $riwayat->fetch_assoc()) {
                            echo "
                            <tr>
                                <td>" . $row['nama_pasien'] . "</td>
                                <td>" . $row['no_pendaftaran'] . "</td>
                                <td>" . date('d/m/Y H:i', strtotime($row['tanggal_periksa'] . ' ' . $row['jam_periksa'])) . "</td>
                                <td><span class='status-badge'>" . ucfirst($row['status']) . "</span></td>
                                <td>
                                    <button class='btn-detail' onclick='lihatDetail(" . htmlspecialchars(json_encode($row)) . ")'>👀 Lihat</button>
                                </td>
                            </tr>
                            ";
                        }
                        ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class='kosong'>📭 Belum ada riwayat pemeriksaan</div>
            <?php } ?>
        </div>
    </div>
    
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <h3>📋 Detail Pemeriksaan</h3>
            <div id="detailContent"></div>
            <button class="btn-tutup" onclick="tutupModal()">Tutup</button>
        </div>
    </div>
    
    <script>
        function lihatDetail(data) {
            const html = `
                <div class="field-label">Nama Pasien:</div>
                <p>${data.nama_pasien}</p>
                
                <div class="field-label">No. Pendaftaran:</div>
                <p>${data.no_pendaftaran}</p>
                
                <div class="field-label">Keluhan:</div>
                <p>${data.keluhan || '-'}</p>
                
                <div class="field-label">Diagnosis:</div>
                <p>${data.diagnosis || '-'}</p>
                
                <div class="field-label">Resep Obat:</div>
                <p style="background: #f5f5f5; padding: 10px; border-radius: 5px;">${data.resep_obat || '-'}</p>
                
                <div class="field-label">Tanggal Periksa:</div>
                <p>${new Date(data.tanggal_periksa).toLocaleDateString('id-ID')} ${data.jam_periksa}</p>
            `;
            document.getElementById('detailContent').innerHTML = html;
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
