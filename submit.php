<?php
include('koneksi.php');

$nama = $_POST['nama'];
$email = $_POST['email'];
$handphone = $_POST['handphone'];

//echo "nama: " . $nama . "<br>";
//echo "email: " . $email . "<br>";
//echo "handphone: " . $handphone . "<br>";

$submit = mysqli_query($koneksi,"INSERT INTO dataa (nama,email,handphone) VALUES ('$nama','$email','$handphone') ");

if ($submit == TRUE){
echo "Berhasil Tersimpan Ke Database";
}else {
    echo "Gagal Tersimpan Ke Database";
}

?>