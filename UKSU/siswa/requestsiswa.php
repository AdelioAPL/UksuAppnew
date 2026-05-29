<?php
    session_start();
    include '../config/koneksi.php';

    // ambil id user login
    $id_siswa = $_SESSION['id_siswa'];

    // Ambil flash notif untuk user (status request terbaru)
    $notif_user = $_SESSION['notif_user'] ?? null;
    unset($_SESSION['notif_user']);

    // tandai bahwa user sudah membuka halaman terkait, supaya dot merah hilang
    $_SESSION['notif_cleared'] = true;

    // INSERT REQUEST

    if(isset($_POST['request'])){

        $nama_obat = $_POST['nama_obat'];
        $keterangan = $_POST['keterangan'];

        mysqli_query($conn, "
            INSERT INTO request_obat
            (id_siswa, nama_obat, keterangan, status)
            VALUES
            ('$id_siswa', '$nama_obat', '$keterangan', 'menunggu')
        ");
    }

    //tampilkan data request
    $data_request = mysqli_query($conn, "
        SELECT * FROM request_obat
        WHERE id_siswa='$id_siswa'
        ORDER BY id_request DESC
    ");

    //hapus
    if(isset($_GET['hapus'])){
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM request_obat WHERE id_request='$id'");
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/requestsiswa.css">
    <link rel="stylesheet" href="assets/notif-nav.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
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

    <div class="container">


        <!-- SIDEBAR -->
        <nav class="sidebar">
            <div class="logo">
                UK<span>SU</span>
            </div>

            <div class="menu">
                <?php
                    // Dot merah: saat ada request dengan status disetujui/ditolak (berarti sudah ada perubahan)
                    $count_request_status = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM request_obat WHERE id_siswa='$id_siswa' AND status IN ('disetujui','ditolak')"));
                    $count_request_status = (int)($count_request_status['total'] ?? 0);
                ?>
                <a href="dashboardsiswa.php"><ion-icon name="home-outline" class="icon"></ion-icon>   Dashboard</a>
                <a class="active"><ion-icon name="git-pull-request-outline" class="icon"></ion-icon>   Request Obat
                    <?php if(($count_request_status > 0) && empty($_SESSION['notif_cleared'])){ echo '<span class="nav-dot" title="Ada perubahan status request"></span>'; } ?>
                </a>
                <a href="riwayatsiswa.php"> <ion-icon name="time-outline" class="icon"></ion-icon>   Riwayat </a>
            </div>
        </nav>

        <div class="main">
            <div class="top-bar">
                <h2>Page <br> request Obat</h2>
                <h3>ID User:  <?php echo $_SESSION['id_user']; ?></h3>
                <a href="../auth/logout.php" class="logout" onclick="return confirm('Yakin ingin keluar?')"><ion-icon name="log-out-outline"></ion-icon>   Logout</a>
            </div>
            <p>Disini kamu bisa request/minta obat yang kamu butuh, ke admin untuk ditambahkan..<br><br></p>
            <div class="card">
                <h3>Request Obat ke Admin</h3>
                <form method="POST">
                    <input type="text" 
                        name="nama_obat" 
                        placeholder="Nama Obat" 
                        required>
                    <input type="text"
                        name="keterangan" 
                        placeholder="Keterangan">
                    <button type="submit" name="request">
                        Request
                    </button>
                </form>
            </div>

            <div class="table-request">
                <h3>Daftar Request Obat</h3>
                <table>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                    <?php while($row = mysqli_fetch_assoc($data_request)) { ?>
                    <tr>
                        <td><?php echo $row['nama_obat']; ?></td>
                        <td><?php echo $row['keterangan']; ?></td>
                        <td><span class="status <?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <?php if($row['status'] == 'disetujui') { ?>
                            <td><a href="dashboardsiswa.php">Cek Obat.</a></td>
                        <?php } else { ?>
                            <td><a href="requestsiswa.php?hapus=<?php echo $row['id_request']; ?>" onclick="return confirm('Yakin ingin menghapus request ini?')">Hapus</a></td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>