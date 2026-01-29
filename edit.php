<?php 
include('koneksi.php');
$no = $_GET['no'];
$data = mysqli_query($koneksi,"SELECT * FROM dataa WHERE no='$no' ");
($baris = mysqli_fetch_array($data))
?>

<html>
<head>
<title>Formulir </title>
</head>
<body>
  <h1> Edit Data
  <p>Silahkan edit data dibawah ini </p>

  <form method="POST" action="update.php">
    <label>Nama:</label>
    <input value="<?php echo $baris['nama']; ?>" type="text" name="nama"
    placeholder="Isi Dengan Nama..." required> 
    <input name="no" value="<?php echo $no; ?>" hidden>
<br><br>
    <label>Email:</label>
    <input value="<?php echo $baris['email']; ?>" type="text" name="email"
    placeholder="Isi Dengan Email..." required> 

<br><br>
    <label>No Handphone:</label>
    <input value="<?php echo $baris['handphone']; ?>" type="number" name="handphone"
    placeholder="Isi Dengan Handphone..." required> 

<br><br>
    <button type="submit">Simpan</button>

  </form> 
</body>
</html>