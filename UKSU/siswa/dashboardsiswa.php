<?php
    session_start();
    include '../config/koneksi.php';


    if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa'){
        header("Location: ../auth/login.php");
        exit();
    }

    // ambil id siswa dari session (untuk notifikasi dot merah)
    $id_siswa = $_SESSION['id_siswa'] ?? null;

    // tandai bahwa user sudah membuka halaman terkait, supaya dot merah hilang
    $_SESSION['notif_cleared'] = true;

    // SIMPLE SEARCH OBAT: filter berdasarkan nama_obat
    $q = isset($_GET['q']) ? trim($_GET['q']) : '';
    if($q !== ''){
        // query LIKE untuk pencarian sederhana
        $q_esc = mysqli_real_escape_string($conn, $q);
        $data_obat = mysqli_query($conn, "SELECT * FROM obat WHERE nama_obat LIKE '%$q_esc%'");
    } else {
        $data_obat = mysqli_query($conn, "SELECT * FROM obat");
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <!-- FONT POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../siswa/assets/dashboardsiswa.css">
    <link rel="stylesheet" href="../siswa/assets/notif-nav.css">

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        card-obat {
            display: inline-block;
            width: 200px;
            margin: 10px;
            vertical-align: top;
        }
    </style>
</head>
<body>

    <style>
        /* Notif popup sederhana */
        .notif-toast{
            position: fixed;
            top: 18px;
            right: 18px;
            background: #111;
            color: #fff;
            padding: 12px 14px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,.25);
            display: none;
            z-index: 9999;
            max-width: 360px;
            font-family: Poppins, sans-serif;
        }
        .notif-toast.show{ display:block; }
        .notif-toast .title{ font-weight: 600; margin-bottom: 6px; }
        .notif-toast button{
            margin-top: 10px;
            border: 0;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
        }
    </style>

    <?php
        $notif_user = $_SESSION['notif_user'] ?? null;
        unset($_SESSION['notif_user']);
    ?>

<div class="container">


    <!-- SIDEBAR -->
    <nav class="sidebar">
        <div class="logo">
            UK<span>SU</span>
        </div>

            <?php
                // Dot merah saat ada request pengajuan yang disetujui/ditolak agar user aware
                $count_notif_status = mysqli_fetch_assoc(
                    mysqli_query($conn, "SELECT COUNT(*) AS total FROM request_obat WHERE id_siswa='$id_siswa' AND status IN ('disetujui','ditolak')")
                );
                $count_notif_status = (int)($count_notif_status['total'] ?? 0);
            ?>
            <div class="menu">
            	<a href="dashboardsiswa.php" class="active"><ion-icon name="home-outline" class="icon"></ion-icon>   Dashboard</a>
            	<a href="requestsiswa.php"><ion-icon name="git-pull-request-outline" class="icon"></ion-icon>   Request Obat
                <?php if(($count_notif_status > 0)){ echo '<span class="nav-dot" title="Ada perubahan status request"></span>'; } ?>
                </a>
            	<a href="riwayatsiswa.php"><ion-icon name="time-outline" class="icon"></ion-icon>   Riwayat </a>
            </div>
    </nav>

    <!-- MAIN -->
    <div class="main">

        <div class="top-bar">
            <h2>Selamat Datang di Dashboard mu, <br> <u><?php echo $_SESSION['nama']; ?></u>!</h2>
            <h3>ID User:  <?php echo $_SESSION['id_user']; ?></h3>
            <a href="../auth/logout.php" class="logout" onclick="return confirm('Yakin ingin keluar?')"><ion-icon name="log-out-outline"></ion-icon>   Logout</a>
        </div>
        <p>Selamat datang di Dashboard siswa! Kamu bisa explore Dashboard mu ya. <br><br></p>

        <!-- SEARCH OBAT-->
        <div class="search">
            <form method="GET" class="search-wrapper">
                <label for="search">Cari Obat</label>
                <input type="text" id="search" name="q" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" placeholder="Masukkan nama obat...">
                <button type="submit"><ion-icon name="search-outline"></ion-icon></button>
                <a href="dashboardsiswa.php" class="btn-clear">Reset</a>
            </form>
        </div>

        <div class="daftar-obat">
            <?php while($row = mysqli_fetch_assoc($data_obat)) { ?>
            <div class="obat-card">
                <img src="../assets/images/<?php echo $row['gambar']; ?>">
                <h4><?php echo $row['nama_obat']; ?></h4>
                <p>Stok: <?php echo $row['stok']; ?></p>
                <div class="detail">
                    <a href="detailobat.php?id=<?php echo $row['id_obat']; ?>" class="btn-detail">
                        Detail
                    </a>
                </div>

                <div class="pinjam">
                    <a href="pinjam.php?id=<?php echo $row['id_obat']; ?>" class="btn-pinjam" onclick="return confirm('Yakin ingin meminjam <?php echo $row['nama_obat']; ?>?')">
                    Ambil Obat
                    </a>
                </div>
            </div>
            <?php } ?>
        </div>

    </div>

</div>

</body>
</html>

