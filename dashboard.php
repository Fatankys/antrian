<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Antrian Rumah Sakit</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: #667eea;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .navbar h1 {
            font-size: 22px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-logout {
            background: #ff6b6b;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .btn-logout:hover {
            background: #ee5a52;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            color: #333;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .menu-card .icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        
        .menu-card h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .role-badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🏥 Sistem Antrian Rumah Sakit</h1>
        <div class="user-info">
            <span><?php echo $nama; ?> <span class="role-badge"><?php echo ucfirst(str_replace('_', ' ', $role)); ?></span></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="menu-grid">
            <?php
            if ($role == 'petugas_loket') {
                echo '
                <a href="loket/pendaftaran.php" class="menu-card">
                    <div class="icon">📋</div>
                    <h3>Daftar Antrian</h3>
                    <p>Mendaftarkan pasien baru</p>
                </a>
                <a href="loket/panggil_pasien.php" class="menu-card">
                    <div class="icon">📢</div>
                    <h3>Panggil Pasien</h3>
                    <p>Memanggil pasien dengan suara</p>
                </a>
                <a href="loket/riwayat.php" class="menu-card">
                    <div class="icon">📊</div>
                    <h3>Riwayat Antrian</h3>
                    <p>Melihat riwayat antrian</p>
                </a>
                ';
            } elseif ($role == 'admin') {
                echo '
                <a href="admin/laporan_pasien.php" class="menu-card">
                    <div class="icon">👥</div>
                    <h3>Laporan Pasien</h3>
                    <p>Lihat semua data pasien</p>
                </a>
                <a href="admin/laporan_pemeriksaan.php" class="menu-card">
                    <div class="icon">🔍</div>
                    <h3>Laporan Pemeriksaan</h3>
                    <p>Lihat hasil pemeriksaan dokter</p>
                </a>
                <a href="admin/laporan_resep.php" class="menu-card">
                    <div class="icon">💊</div>
                    <h3>Laporan Resep</h3>
                    <p>Lihat resep yang diberikan</p>
                </a>
                <a href="admin/laporan_petugas.php" class="menu-card">
                    <div class="icon">👨‍💼</div>
                    <h3>Laporan Petugas</h3>
                    <p>Performa petugas loket</p>
                </a>
                ';
            } elseif ($role == 'dokter') {
                echo '
                <a href="dokter/pasien_menunggu.php" class="menu-card">
                    <div class="icon">⏳</div>
                    <h3>Pasien Menunggu</h3>
                    <p>Lihat pasien yang menunggu diperiksa</p>
                </a>
                <a href="dokter/pemeriksaan.php" class="menu-card">
                    <div class="icon">🩺</div>
                    <h3>Periksa Pasien</h3>
                    <p>Melakukan pemeriksaan pasien</p>
                </a>
                <a href="dokter/riwayat_pemeriksaan.php" class="menu-card">
                    <div class="icon">📋</div>
                    <h3>Riwayat Pemeriksaan</h3>
                    <p>Lihat riwayat pemeriksaan</p>
                </a>
                ';
            } elseif ($role == 'petugas_resep') {
                echo '
                <a href="resep/resep_menunggu.php" class="menu-card">
                    <div class="icon">⏳</div>
                    <h3>Resep Menunggu</h3>
                    <p>Lihat resep yang belum diberikan</p>
                </a>
                <a href="resep/berikan_resep.php" class="menu-card">
                    <div class="icon">💊</div>
                    <h3>Berikan Resep</h3>
                    <p>Memberikan resep kepada pasien</p>
                </a>
                <a href="resep/riwayat_resep.php" class="menu-card">
                    <div class="icon">📊</div>
                    <h3>Riwayat Resep</h3>
                    <p>Lihat riwayat resep yang diberikan</p>
                </a>
                ';
            }
            ?>
        </div>
    </div>
</body>
</html>
