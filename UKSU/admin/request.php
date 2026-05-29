<?php
    session_start();
    include '../config/koneksi.php';

    //Ambil data + siswa
    $data = mysqli_query($conn, "SELECT request_obat.*, siswa.nama, siswa.kelas FROM request_obat JOIN siswa ON request_obat.id_siswa = siswa.id_siswa
    ORDER BY request_obat.id_request DESC");

        // HAPUS
    if(isset($_GET['hapus'])){
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM request_obat WHERE id_request='$id'");
    }


    //disetujui
    if(isset($_GET['disetujui'])){
        $id = $_GET['disetujui'];

        mysqli_query($conn, "UPDATE request_obat SET status = 'disetujui' WHERE id_request = '$id'");

        // Flash notification untuk user (akan ditampilkan saat user buka halaman siswa yang relevan)
        $_SESSION['notif_user'] = "Request kamu disetujui. Silakan cek status di halaman Request Obat.";
        // penanda agar dot merah hilang setelah user membuka salah satu halaman siswa
        $_SESSION['notif_cleared'] = false;


        header("Location: request.php");
        exit();
    }

    //ditolak
    if(isset($_GET['ditolak'])){
        $id = $_GET['ditolak'];

        mysqli_query($conn, "UPDATE request_obat SET status = 'ditolak' WHERE id_request = '$id'");

        // Flash notification untuk user (akan ditampilkan saat user buka requestsiswa.php)
        $_SESSION['notif_user'] = "Request kamu ditolak. Silakan ajukan request lagi jika dibutuhkan.";

        header("Location: request.php");
        exit();
    }


    //menghapus
    if(isset($_GET['hapus'])){
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM request_obat WHERE id_request='$id'");
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- FONT POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/request.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <title>Request Obat - UKSU Admin</title>
    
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
    <?php
        // Notif admin: jumlah request menunggu saat halaman dibuka
        $count_menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM request_obat WHERE status='menunggu'"));
        $count_menunggu = (int)($count_menunggu['total'] ?? 0);
    ?>
    <div id="notifToast" class="notif-toast">
        <div class="title">Notifikasi Admin</div>
        <div id="notifMsg">-</div>
        <button type="button" onclick="document.getElementById('notifToast').classList.remove('show')">Tutup</button>
    </div>

    <script>
        (function(){
            const count = <?php echo (int)$count_menunggu; ?>;
            const toast = document.getElementById('notifToast');
            const msg = document.getElementById('notifMsg');
            if(count > 0){
                msg.textContent = `Ada ${count} request obat yang masih menunggu.`;
                toast.classList.add('show');
            }
        })();
    </script>

    <div class="container">
        <div class="sidebar">
            <div class="logo">
                UK<span>SU</span>
            </div>

            <div class="menu">
                <a href="dashboard.php">Dashboard</a>
                <a href="obat.php">Obat</a>
                <a class="active" href="request.php">Request Obat</a>
                <a href="pengambilan.php">Pengambilan & Riwayat</a>
            </div>
        </div>

        <!-- MAIN -->
        <div class="main">
            <div class="top-bar">
                <h2>Request Obat</h2>
                <a href="../auth/logout.php" class="logout"><ion-icon name="log-out-outline"></ion-icon>   Logout</a>
            </div>

            <div class="card">
                <table>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Nama Obat</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th>-</th>
                    <th>Aksi</th>
                </tr>

                <?php while($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['kelas']; ?></td>
                    <td><?php echo $row['nama_obat']; ?></td>
                    <td><?php echo $row['keterangan']; ?></td>
                    <td>
                        <span class="status <?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></span>
                        <?php if($row['status'] == 'menunggu') { ?>
                            <a href="request.php?disetujui=<?php echo $row['id_request']; ?>">Setujui</a> |
                            <a href="request.php?ditolak=<?php echo $row['id_request']; ?>">Tolak</a>
                        <?php } ?>
                    </td>
                    <td class="aksi">
                        <?php if($row['status'] == 'disetujui') { ?>
                            <a href="obat.php">Obat bisa ditambahkan</a>
                        <?php }  ?>
                    </td>
                    <td><a href="request.php?hapus=<?php echo $row['id_request']; ?>" onclick="return confirm('Yakin ingin menghapus request ini?')">Hapus</a></td>
                </tr>
                <?php } ?>
                </table>
            </div>
        </div> <!-- end main -->
    </div> <!-- end container -->



</body>
</html>