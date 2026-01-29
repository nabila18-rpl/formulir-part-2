<?php
include('koneksi.php');

$no = $_POST['no'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$handphone = $_POST['handphone'];

//echo "nama: " . $nama . "<br>";
//echo "email: " . $email . "<br>";
//echo "handphone: " . $handphone . "<br>";

$update = mysqli_query($koneksi,"UPDATE dataa SET nama='$nama',email='$email',handphone='$handphone' WHERE no='$no' ");
if ($update == TRUE){
echo "Berhasil Terupdate Ke Database";
header("location:data.php");
}else {
    echo "Gagal Terupdate Ke Database";
}

?>