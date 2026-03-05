<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="../font/css/font-awesome.css">

  <title>Data Buku</title>

      <a href="?halaman=input_anggota" class="btn btn-primary mb-3">
        Tambah Data Anggota
      </a>

      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th>No</th>
            <th>Nis</th>
            <th>Nama_anggota</th>
            <th>Username</th>
            <th>Password</th>
            <th>Kelas</th>
            <th>Kelola</th>
          </tr>
        </thead>
        <tbody>
    <?php
    $no = 1;
    include'../koneksi.php';
    $query = "SELECT*FROM anggota ORDER BY id_anggota DESC";
    $data = mysqli_query($koneksi, $query);
    foreach($data as $anggota){ ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $anggota['nis'] ?></td>
        <td><?= $anggota['nama_anggota'] ?></td>
        <td><?= $anggota['username'] ?></td>
        <td><?= $anggota['password'] ?></td>
        <td><?= $anggota['kelas'] ?></td>
        <td>

        <a class="btn btn-success" href="?halaman=edit_anggota&id=<?= $anggota['id_anggota']?>">Edit</a>
        <a class="btn btn-danger" onclick="return confirm('yakin data dihapus')" href="?halaman=hapus_anggota&id=<?= $anggota['id_anggota']?>">hapus</a>
        </td>
        </tr>
<?php } ?>
</tbody>
</table>