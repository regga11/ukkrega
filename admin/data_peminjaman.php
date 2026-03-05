<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="../font/css/font-awesome.css">

  <title>Data Buku</title>

      <a href="?halaman=input_peminjaman" class="btn btn-primary mb-3">
        Tambah Data Buku
      </a>

<table class="table table-bordered table-striped">
        <thead class="thead-dark">
        <th>No</th>
        <th>NIS</th>
        <th>Nama Anggota</th>
        <th>Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Kelola</th>
    </tr>

<?php
include '../koneksi.php';
$no = 1;
$query = "SELECT * FROM transaksi
          JOIN buku ON buku.id_buku = transaksi.id_buku
          JOIN anggota ON anggota.id_anggota = transaksi.id_anggota
          WHERE transaksi.status_transaksi='Peminjaman'
          ORDER BY transaksi.id_transaksi DESC";

$data = mysqli_query($koneksi, $query);
foreach($data as $pinjam){ ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $pinjam['nis']; ?></td>
        <td><?= $pinjam['nama_anggota']; ?></td>
        <td><?= $pinjam['judul_buku']; ?></td>
        <td><?= $pinjam['tgl_pinjam']; ?></td>
        <td>
            <?php
            $pesanKembali = "Pengembalian buku oleh {$pinjam['nama_anggota']}, Buku {$pinjam['judul_buku']}";
            $pesanHapus   = "Anda yakin ingin menghapus data {$pinjam['nama_anggota']}, Buku {$pinjam['judul_buku']}";
            ?>
            <a onclick="pengembalian('<?= $pesanKembali ?>',<?= $pinjam['id_transaksi'] ?>,<?= $pinjam['id_buku'] ?>)" 
               class="btn btn-primary text-white">Pengembalian</a>

            <a onclick="hapus('<?= $pesanHapus ?>',<?= $pinjam['id_transaksi'] ?>,<?= $pinjam['id_buku'] ?>)" 
               class="btn btn-danger text-white">Hapus</a>
        </td>
    </tr>
<?php } ?>
</table>

<hr>

<h4>  Data Pengembalian</h4>

<table class="table table-bordered table-striped">
        <thead class="thead-dark">
        <th>No</th>
        <th>NIS</th>
        <th>Nama Anggota</th>
        <th>Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Pengembalian</th>
        <th>Kelola</th>
    </tr>

<?php
$no = 1;
$query = "SELECT * FROM transaksi
          JOIN buku ON buku.id_buku = transaksi.id_buku
          JOIN anggota ON anggota.id_anggota = transaksi.id_anggota
          WHERE transaksi.status_transaksi='Pengembalian'
          ORDER BY transaksi.id_transaksi DESC";

$data = mysqli_query($koneksi, $query);
foreach($data as $pinjam){ ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $pinjam['nis']; ?></td>
        <td><?= $pinjam['nama_anggota']; ?></td>
        <td><?= $pinjam['judul_buku']; ?></td>
        <td><?= $pinjam['tgl_pinjam']; ?></td>
        <td><?= $pinjam['tgl_kembali']; ?></td>
        <td>
            <?php
            $pesanHapus = "Anda yakin ingin menghapus data {$pinjam['nama_anggota']}, Buku {$pinjam['judul_buku']}";
            ?>
            <a onclick="hapus('<?= $pesanHapus ?>',<?= $pinjam['id_transaksi'] ?>,<?= $pinjam['id_buku'] ?>)" 
               class="btn btn-danger text-white">Hapus</a>
        </td>
    </tr>
<?php } ?>
</table>

<script>
function pengembalian(pesan,id_transaksi,id_buku){
    if(confirm(pesan)){
        window.location.href = '?halaman=proses_pengembalian&id=' + id_transaksi + '&buku=' + id_buku;
    }
}

function hapus(pesan,id_transaksi,id_buku){
    if(confirm(pesan)){
        window.location.href = '?halaman=hapus&id=' + id_transaksi + '&buku=' + id_buku;
    }
}
</script>