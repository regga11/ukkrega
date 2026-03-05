<h4>📚 Tambah Data Buku</h4>
<form method="post" action="" enctype="multipart/form-data" class="mt-3">
    <input name="judul_buku" type="text" class="form-control mb-2" placeholder="Judul Buku" required>
    <input name="pengarang" type="text" class="form-control mb-2" placeholder="Pengarang" required>
    <input name="penerbit" type="text" class="form-control mb-2" placeholder="Penerbit" required>
    <input name="tahun_terbit" type="number" class="form-control mb-2" placeholder="Tahun Terbit" required>
    <input name="image" type="file" class="form-control mb-3" accept="image/*" required>
    <button name="tombol" type="submit" class="btn btn-primary">
        💾 SIMPAN
    </button>
</form>

<?php

if(isset($_POST['tombol'])){

    $judul_buku     = $_POST['judul_buku'];
    $pengarang      = $_POST['pengarang'];
    $penerbit       = $_POST['penerbit'];
    $tahun_terbit   = $_POST['tahun_terbit'];
    $status         = "tersedia";
    $namaFile   = $_FILES['image']['name'];
    $tmpName    = $_FILES['image']['tmp_name'];
    $namaBaru = time() . "_" . $namaFile;

    move_uploaded_file($tmpName, "../uploads/" . $namaBaru);

    include '../koneksi.php';

    $query = "INSERT INTO buku
              (judul_buku,pengarang,penerbit,tahun_terbit,status,image)
              VALUES
              ('$judul_buku','$pengarang','$penerbit','$tahun_terbit','$status','$namaBaru')";

    $data  = mysqli_query($koneksi,$query);

    if($data){
        echo "<script>alert('✅ Data + foto berhasil tersimpan'); 
              window.location.assign('?halaman=data_buku');</script>";
    }else{
        echo "<script>alert('❌ Data gagal tersimpan'); 
              window.location.assign('?halaman=input_buku');</script>";
    }
}
?>