<?php
    session_start();
    include '../config/koneksi.php';

        if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa'){
        header("Location: ../auth/login.php");
        exit();
    }

    // ambil id dari URL
    $id = $_GET['id'];
    // query ambil data obat
    $query = mysqli_query($conn, "
        SELECT * FROM obat 
        WHERE id_obat='$id'
    ");
    // ubah hasil query jadi array
    $row = mysqli_fetch_assoc($query);


?>      



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../siswa/assets/detailobat.css">
    <link rel="stylesheet" href="../siswa/assets/notif-nav.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>
    <div class="container">

            <!-- SIDEBAR -->
        <nav class="sidebar">
            <div class="logo">
                UK<span>SU</span>
            </div>

            <div class="menu">
                <a href="dashboardsiswa.php"><ion-icon name="home-outline" class="icon"></ion-icon>   Dashboard</a>
                <a href="requestsiswa.php"><ion-icon name="git-pull-request-outline" class="icon"></ion-icon>   Request Obat</a>
                <a href="riwayatsiswa.php"><ion-icon name="time-outline" class="icon"></ion-icon>   Riwayat</a>
            </div>
        </nav>

        <div class="main">
            <div class="topbar">
                <h2>Detail dari Obat, <br> <u><?php echo $row['nama_obat']; ?> </u> </h2>
                <a href="dashboardsiswa.php">Kembali</a>
            </div>


            
            <div class="obat">
                    <img src="../assets/images/<?php echo $row['gambar']; ?>">
                    <h4>Nama: <?php echo $row['nama_obat']; ?></h4>
                    <p>Stok: <?php echo $row['stok']; ?></p>
                    <p>Keterangan: <?php echo $row['keterangan']?></p>

                <div class="pinjam">
                    <a href="pinjam.php?id=<?php echo $row['id_obat']; ?>" class="btn-pinjam">
                    Ambil Obat
                    </a>
                </div>
            </div>
    </div>
</body>
</html>