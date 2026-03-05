<h4>📚 Tambah Data Anggota</h4>
<form method="post" action="#" class="mt-3">
    <input name="nis" type="text" class="form-control mb-2" placeholder="nis" required>
    <input name="nama_anggota" type="text" class="form-control mb-2" placeholder="nama_anggota" required>
    <input name="username" type="text" class="form-control mb-2" placeholder="username" required>
    <input name="password" type="text" class="form-control mb-2" placeholder="Password" required>
    <input name="kelas" type="text" class="form-control mb-2" placeholder="kelas" required>
    <button name="tombol" type="submit" class="btn btn-primary">💾 SIMPAN</button>
</form>

<?php

if(isset($_POST['tombol'])){
    $nis     = $_POST['nis'];
    $nama_anggota      = $_POST['nama_anggota'];
    $username       = $_POST['username'];
    $pass  = $_POST['password'];
    $kelas         = $_POST['kelas'];

    include'../koneksi.php';
    $query = "INSERT INTO anggota(nis,nama_anggota,username,password,kelas) VALUES('$nis','$nama_anggota','$username','$pass','$kelas')";
    $data  = mysqli_query($koneksi,$query);

    if($data){
        echo "<script>alert('✅ data tersimpan'); window.location.assign('?halaman=data_anggota');</script>";
    }else{
        echo "<script>alert('😔 data gagal tersimpan'); window.location.assign('?halaman=input_anggota');</script>";
    }

}
