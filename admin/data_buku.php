<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="../font/css/font-awesome.css">

  <title>Data Buku</title>

      <a href="?halaman=input_buku" class="btn btn-primary mb-3">
        Tambah Data Buku
      </a>

      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>Status</th>
            <th>Kelola</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          include '../koneksi.php';
          $query = "SELECT * FROM buku ORDER BY id_buku DESC";
          $data = mysqli_query($koneksi, $query);

          foreach ($data as $buku) { ?>
            <tr>
              <td><?= $no++; ?></td>
              <td>
                <div class="d-flex align-items-center">

        <img src="../uploads/<?= !empty($buku['image']) ? $buku['image'] : 'no-image.png'; ?>"
             width="60"
             height="80"
             style="object-fit:cover;border-radius:6px;"
             class="mr-3">
       <strong> <?= $buku['judul_buku']; ?></td></strong>
              <td><?= $buku['pengarang']; ?></td>
              <td><?= $buku['penerbit']; ?></td>
              <td><?= $buku['tahun_terbit']; ?></td>
              <td><?= $buku['status']; ?></td>
              <td>
                <a class="btn btn-success btn-sm"
                   href="?halaman=edit_buku&id=<?= $buku['id_buku']; ?>">
                   Edit
                </a>

                <a class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin data dihapus?')"
                   href="?halaman=hapus_buku&id=<?= $buku['id_buku']; ?>">
                   Hapus
                </a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
</body>
</html>