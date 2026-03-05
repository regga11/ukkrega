<?php
session_start();
if (empty($_SESSION['id_admin'])) {
    header("Location: ../login-admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../font/css/font-awesome.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="?">Perpustakaan Digital</a>

        <div class="ml-auto">
            <span class="text-white mr-3">
                <?= $_SESSION['nama_admin']; ?>
            </span>
            <a href="../logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 bg-dark pt-4" 
             style="min-height:100vh; margin-top:56px;">
            <ul class="nav flex-column">

                <li class="nav-item">
                    <a class="nav-link text-white" href="?">
                        <i class="fa fa-tachometer"></i> Dashboard
                    </a>
                    <hr class="bg-secondary">
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="?halaman=data_buku">
                        <i class="fa fa-book"></i> Kelola Buku
                    </a>
                    <hr class="bg-secondary">
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="?halaman=data_anggota">
                        <i class="fa fa-users"></i> Kelola Anggota
                    </a>
                    <hr class="bg-secondary">
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="?halaman=data_peminjaman">
                        <i class="fa fa-exchange"></i> Peminjaman
                    </a>
                    <hr class="bg-secondary">
                </li>

            </ul>
        </div>

        <!-- KONTEN UTAMA -->
        <!-- KONTEN UTAMA -->
<div class="col-md-10" style="margin-top:70px;">
    
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-body">

                <?php
                $halaman = isset($_GET['halaman']) ? $_GET['halaman'] : '';

                if (file_exists($halaman.".php")){
                    include $halaman.".php";
                } else {
                ?>

                <h4>Selamat Datang <?= $_SESSION['nama_admin']; ?> 👋</h4>
                <hr>

                <p class="text-muted">
                    Selamat datang di <b>Sistem Perpustakaan Digital</b>.  
                    Gunakan menu di sebelah kiri untuk mengelola data buku, anggota, dan peminjaman.
                </p>

                <?php } ?>

            </div>
        </div>
    </div>

</div>

</body>
</html>