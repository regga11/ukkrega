<?php
include '../koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id == "") {
    echo "<script>alert('ID tidak ditemukan'); window.location='?halaman=data_buku';</script>";
    exit;
}

// Ambil data lama
$query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$buku  = mysqli_fetch_assoc($query);

if(!$buku){
    echo "<script>alert('Data tidak ditemukan'); window.location='?halaman=data_buku';</script>";
    exit;
}

if(isset($_POST['tombol'])){

    $judul_buku     = $_POST['judul_buku'];
    $pengarang      = $_POST['pengarang'];
    $penerbit       = $_POST['penerbit'];
    $tahun_terbit   = $_POST['tahun_terbit'];
    $status         = "tersedia";

    $namaGambarLama = $buku['image'];
    $namaGambarBaru = $namaGambarLama;

    // CEK APAKAH UPLOAD FOTO BARU
    if(!empty($_FILES['image']['name'])){

        $fileName   = $_FILES['image']['name'];
        $tmpName    = $_FILES['image']['tmp_name'];
        $namaBaru   = time() . "_" . $fileName;

        move_uploaded_file($tmpName, "../uploads/" . $namaBaru);

        // Hapus foto lama jika ada
        if(!empty($namaGambarLama) && file_exists("../uploads/" . $namaGambarLama)){
            unlink("../uploads/" . $namaGambarLama);
        }

        $namaGambarBaru = $namaBaru;
    }

    $update = mysqli_query($koneksi,
        "UPDATE buku SET
        judul_buku='$judul_buku',
        pengarang='$pengarang',
        penerbit='$penerbit',
        tahun_terbit='$tahun_terbit',
        status='$status',
        image='$namaGambarBaru'
        WHERE id_buku='$id'"
    );

    if($update){
        echo "<script>alert('✅ Data berhasil diupdate'); window.location='?halaman=data_buku';</script>";
    }else{
        echo "<script>alert('❌ Data gagal diupdate');</script>";
    }
}
?>

<h4>📚 Edit Data Buku</h4>

<form method="post" enctype="multipart/form-data" class="mt-3">

    <input name="judul_buku" type="text" class="form-control mb-2"
           value="<?= $buku['judul_buku']; ?>" required>
    <input name="pengarang" type="text" class="form-control mb-2"
           value="<?= $buku['pengarang']; ?>" required>
    <input name="penerbit" type="text" class="form-control mb-2"
           value="<?= $buku['penerbit']; ?>" required>
    <input name="tahun_terbit" type="number" class="form-control mb-2"
           value="<?= $buku['tahun_terbit']; ?>" required>

    <label>Cover Saat Ini:</label><br>
    <img src="../uploads/<?= !empty($buku['image']) ? $buku['image'] : 'no-image.png'; ?>"
         width="120"
         class="mb-3"
         style="border-radius:8px;"><br>

    <label>Ganti Cover (Opsional)</label>
    <input name="image" type="file" class="form-control mb-3" accept="image/*">

    <button name="tombol" type="submit" class="btn btn-primary">
        💾 UPDATE
    </button>
</form>