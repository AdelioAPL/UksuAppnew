<?php
    session_start();
    include '../config/koneksi.php';

        if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa'){
        header("Location: ../auth/login.php");
        exit();
    }

    $id_siswa = $_SESSION['id_siswa'];

    // tandai bahwa user sudah membuka halaman terkait, supaya dot merah hilang
    $_SESSION['notif_cleared'] = true;
    // Hapus riwayat (hanya untuk status selain disetujui)
    if(isset($_GET['hapus'])){
        $id_ambil = $_GET['hapus'];
        // delete data pengambilan
        mysqli_query($conn, "DELETE FROM pengambilan WHERE id_ambil='$id_ambil' AND id_siswa='$id_siswa'");
        header("Location: riwayatsiswa.php");
        exit();
    }

    $data_riwayat = mysqli_query($conn, "
        SELECT * FROM pengambilan
        JOIN obat ON pengambilan.id_obat = obat.id_obat
        WHERE pengambilan.id_siswa='$id_siswa'
        ORDER BY pengambilan.tanggal DESC
    ");




?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../siswa/assets/riwayatsiswa.css">
    <link rel="stylesheet" href="../siswa/assets/notif-nav.css">

    <title>Document</title>
</head>
<body>
    <div class="container">
            <!-- SIDEBAR -->
        <nav class="sidebar">
            <div class="logo">
                UK<span>SU</span>
            </div>

            <?php
                // Dot merah saat ada request pengajuan yang disetujui/ditolak
                $count_notif_status = mysqli_fetch_assoc(
                    mysqli_query($conn, "SELECT COUNT(*) AS total FROM request_obat WHERE id_siswa='$id_siswa' AND status IN ('disetujui','ditolak')")
                );
                $count_notif_status = (int)($count_notif_status['total'] ?? 0);
            ?>
            <div class="menu">
                <a href="dashboardsiswa.php"><ion-icon name="home-outline" class="icon"></ion-icon>   Dashboard</a>
                <a href="requestsiswa.php"><ion-icon name="git-pull-request-outline" class="icon"></ion-icon>   Request Obat
                    <?php if(($count_notif_status > 0) && empty($_SESSION['notif_cleared'])){ echo '<span class="nav-dot" title="Ada perubahan status request"></span>'; } ?>
                </a>
                <a class="active"><ion-icon name="time-outline" class="icon"></ion-icon>   Riwayat </a>
            </div>
        </nav>

        <div class="main">
            <div class="top-bar">
                <h2>Page <br>
                riwayat pengambilan obat mu!</h2>
                <h3>ID User:  <?php echo $_SESSION['id_user']; ?></h3>
                <a href="../auth/logout.php" class="logout" onclick="return confirm('Yakin ingin keluar?')"><ion-icon name="log-out-outline"></ion-icon>   Logout</a>
            </div>

            <div class="riwayat">
                <h3>Obat Obat yang kamu ambil...</h3>
                <table>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Tanggal Pengambilan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                    <?php while($row = mysqli_fetch_assoc($data_riwayat)) { ?>
                    <tr>
                        <td><?php echo $row['nama_obat']; ?> </td>
                        <td><?php echo $row['tanggal']; ?> </td>
                        <td><span class="status <?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <?php
                            // tombol hapus hanya untuk riwayat yang belum diproses (ditolak/menunggu)
                            // status disetujui tetap menampilkan informasi
                            if($row['status'] == 'disetujui') {
                        ?>
                            <td>
                                <p>Pergi ke UKS.</p>
                            </td>
                        <?php
                            } else {
                        ?>
                            <td>
                                <a href="riwayatsiswa.php?hapus=<?php echo $row['id_ambil']; ?>" 
                                    onclick="return confirm('Yakin ingin menghapus riwayat ini?')">Hapus</a>
                            </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                </table>
            </div>


        </div>
    </div>
</body>
</html>