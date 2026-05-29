<?php

    session_start();
    include '../config/koneksi.php';

    // cek login
    if(!isset($_SESSION['id_siswa'])){
        header("Location: ../auth/login.php");
        exit();
    }

    // ambil id siswa dari session
    $id_siswa = $_SESSION['id_siswa'];
    // ambil id obat dari URL
    $id_obat = $_GET['id'];
    // tanggal sekarang
    $tanggal = date('Y-m-d');
    // status awal
    $status = "menunggu";

    // simpan ke tabel pengambilan
    mysqli_query($conn, "
        INSERT INTO pengambilan(id_siswa, id_obat, tanggal, status)
        VALUES('$id_siswa', '$id_obat', '$tanggal', '$status')
    ");

    // flash notification untuk ditampilkan di dashboard
    $_SESSION['notif_user'] = "Berhasil! Pengambilan obat Anda sudah masuk ke antrian (menunggu).";

    // balik ke dashboard
    header("Location: ../siswa/dashboardsiswa.php");
    exit();


?>