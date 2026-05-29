<?php
    session_start();
    include '../config/koneksi.php';


    // SETUJUI
    if(isset($_POST['disetujui'])){
        $id = $_POST['id_ambil'];
        $catatan = $_POST['catatan'];

        mysqli_query($conn, "
            UPDATE pengambilan 
            SET status='disetujui' 
            WHERE id_ambil='$id'
        ");

        mysqli_query($conn, "
            UPDATE obat 
            JOIN pengambilan ON obat.id_obat = pengambilan.id_obat
            SET obat.stok = obat.stok - 1
            WHERE pengambilan.id_ambil = '$id'
        ");

        mysqli_query($conn, "
            INSERT INTO detail_pengambilan(id_ambil, catatan)
            VALUES ('$id', '$catatan')
        ");

        header("Location: pengambilan.php");
        exit();
    }

    // HAPUS REQUEST
    if(isset($_GET['hapus'])){

        $id = $_GET['hapus'];

        mysqli_query($conn, "
            DELETE FROM pengambilan
            WHERE id_ambil='$id'
        ");

        header("Location: pengambilan.php");
        exit();
    }


    // DITOLAK
    if(isset($_GET['ditolak'])){
        $id = $_GET['ditolak'];

        mysqli_query($conn, "
            UPDATE pengambilan 
            SET status='ditolak' 
            WHERE id_ambil='$id'
        ");

        header("Location: pengambilan.php");
        exit();
    }

    // QUERY 1: DATA MENUNGGU
    $data = mysqli_query($conn, "
        SELECT 
            pengambilan.id_ambil,
            siswa.nama,
            siswa.kelas,
            obat.nama_obat,
            pengambilan.tanggal,
            pengambilan.status
        FROM pengambilan
        JOIN siswa ON pengambilan.id_siswa = siswa.id_siswa
        JOIN obat ON pengambilan.id_obat = obat.id_obat
        WHERE pengambilan.status = 'menunggu'
        ORDER BY pengambilan.tanggal DESC
    ");


    // QUERY 2R: RIWAYAT

    $data_setuju = mysqli_query($conn, "
        SELECT 
            pengambilan.id_ambil,
            siswa.nama,
            siswa.kelas,
            obat.nama_obat,
            pengambilan.tanggal,
            detail_pengambilan.catatan
        FROM pengambilan
        JOIN siswa ON pengambilan.id_siswa = siswa.id_siswa
        JOIN obat ON pengambilan.id_obat = obat.id_obat
        LEFT JOIN detail_pengambilan 
            ON pengambilan.id_ambil = detail_pengambilan.id_ambil
        WHERE pengambilan.status = 'disetujui'
    ");

    // Notif admin: jumlah pengambilan menunggu saat halaman dibuka
    $count_pengambilan_menunggu = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengambilan WHERE status='menunggu'")
    );
    $count_pengambilan_menunggu = (int)($count_pengambilan_menunggu['total'] ?? 0);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <!-- FONT POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/pengambilan.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <title>Pengambilan & Riwayat - UKSU Admin</title>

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
</head>
<body>
    <div id="notifToast" class="notif-toast">
        <div class="title">Notifikasi Admin</div>
        <div id="notifMsg">-</div>
        <button type="button" onclick="document.getElementById('notifToast').classList.remove('show')">Tutup</button>
    </div>

    <script>
        (function(){
            const count = <?php echo (int)$count_pengambilan_menunggu; ?>;
            const toast = document.getElementById('notifToast');
            const msg = document.getElementById('notifMsg');
            if(count > 0){
                msg.textContent = `Ada ${count} pengambilan yang masih menunggu.`;
                toast.classList.add('show');
            }
        })();
    </script>

    <div class="container">
                <!-- SIDEBAR -->
                <div class="sidebar">
                    <div class="logo">
                        UK<span>SU</span>
                    </div>

                    <div class="menu">
                        <a href="dashboard.php">Dashboard</a>
                        <a href="obat.php">Obat</a>
                        <a href="request.php">Request Obat</a>
                        <a href="pengambilan.php" class="active">Pengambilan & Riwayat</a>
                    </div>
                </div>
            <!-- MAIN -->
            <div class="main">
                        <div class="top-bar">
                            <h2>Pengambilan & Riwayat</h2>
                            <a href="../auth/logout.php" class="logout"><ion-icon name="log-out-outline"></ion-icon>   Logout</a>
                        </div>

                        <div class="section">
                            <h2>Pengambilan</h2>

                <table>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Nama Obat</th>
                        <th>Tanggal Pengambilan</th>
                        <th>Status</th>
                    </tr>

                    <?php while($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['kelas']; ?></td>
                        <td><?php echo $row['nama_obat']; ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal'])); ?></td>
                        <td>
                        <?php if($row['status'] == 'menunggu') { ?>
                        <form method="POST">
                            <input type="hidden" name="id_ambil" value="<?php echo $row['id_ambil']; ?>">
                            <input type="text" name="catatan" placeholder="Catatan..." required>
                            <button type="submit" name="disetujui">Terima</button>
                        </form>
                            <a href="pengambilan.php?ditolak=<?php echo $row['id_ambil']; ?>">Tolak</a>
                        <?php } else { ?>
                            Sudah diproses
                        <?php } ?>
                    </tr>
                    <?php } ?>
                    </table>
                        </div> <!-- end section -->

                    <div class='section'>
                            <h2>Riwayat Pengambilan</h2>
                            <table class='riwayat-table'>
                        <tr>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Obat</th>
                            <th>Tanggal Pengambilan</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>

                        <?php while($row = mysqli_fetch_assoc($data_setuju)) { ?>
                        <tr>
                            <td><?php echo $row['nama']?></td>
                            <td><?php echo $row['kelas']?></td>
                            <td><?php echo $row['nama_obat']?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal']))?></td>
                            <td>
                            <?php echo $row['catatan'] ? $row['catatan'] : '-'; ?>
                            </td>
                            <td>
                                <a href="pengambilan.php?hapus=<?php echo $row['id_ambil']; ?>" 
                                onclick="return confirm('Yakin mau hapus data ini?')">
                                Hapus
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                        </table>
                        </div> <!-- end riwayat section -->

                </div> <!-- end main -->
        </div> <!-- end container -->

</body>
</html>
