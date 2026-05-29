z<?php

session_start();
include '../config/koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ambil data user
    // JOIN user dan siswa
    $query = mysqli_query($conn, "
        SELECT *
        FROM user
        JOIN siswa ON user.id_user = siswa.id_user
        WHERE user.username='$username'
        AND siswa.nama='$nama'
    ");


    $row = mysqli_fetch_assoc($query);

    // cek user ada atau tidak
    if($row){
        // cek password
        if($password == $row['password']){

            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['id_siswa'] = $row['id_siswa'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['role'] = $row['role'];
            // pindah halaman
            if($row['role'] == 'admin'){
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../siswa/dashboardsiswa.php");
            }
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }

}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login UKSU</title>
    <link rel="stylesheet" href="../auth/assets/logincss.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <h2>Selamat datang</h2>
            <h1 class="logo"UKSU</h1>
            <p class="subtitle">Login Page</p>

            <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

            <form method="POST">
                <input type="text" name="nama" placeholder="Nama Lengkap" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                

                <p class="register-text">
                    Tidak punya akun? <a href="register.php">Register</a>
                </p>
                <button type="submit" name="login">Submit</button>
            </form>
            </div>

</body>
</html>