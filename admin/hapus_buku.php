<?php
include '../koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT image FROM buku WHERE id_buku='$id'");
$data  = mysqli_fetch_assoc($query);
$gambar = $data['image'];

if(!empty($gambar)){
    $path = "../uploads/" . $gambar;
    if(file_exists($path)){
        unlink($path);
    }
}

$delete = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id'");

if($delete){
    echo "<script>
            alert('✅ Data & foto berhasil dihapus');
            window.location='?halaman=data_buku';
          </script>";
}else{
    echo "<script>
            alert('❌ Data gagal dihapus');
            window.location='?halaman=data_buku';
          </script>";
}
?>