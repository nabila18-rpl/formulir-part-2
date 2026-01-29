<?php
include('koneksi.php');
$no = $_GET['no'];

// echo $no;

$hapus = mysqli_query($koneksi, "DELETE FROM dataa WHERE no='$no' ");
if ($hapus == TRUE){
echo "Berhasil Terhapus Dari Database";
header("location:data.php");
}else {
    echo "Gagal Terhapus Dari Database";
}