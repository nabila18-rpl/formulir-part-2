<html>
<head>
<title>Formulir </title>
</head>
<body>
  <h1> Data Formulir </h1>
  <p>Berikut adalah data yang sudah terdaftar</p>

<?php 
include('koneksi.php');

$data = mysqli_query($koneksi,"SELECT * FROM dataa");
while($baris = mysqli_fetch_array($data)){
}
?>

<table>
  <thead>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Handphone</th>
    <th>Opsi</th>
  </thead>
  <tbody>

  <?php 
include('koneksi.php');
$data = mysqli_query($koneksi,"SELECT * FROM dataa");
$no = 0;
while($baris = mysqli_fetch_array($data)){
$no++;

?>
    <tr>
      <td><?php echo $no; ?></td>
      <td><?php echo $baris['nama']; ?></td>
      <td><?php echo $baris['email']; ?></td>
      <td><?php echo $baris['handphone']; ?></td>
      <td>
        <a href="edit.php?no=<?php echo $baris['no'] ?>">EDIT </a>
        <a href="hapus.php?no=<?php echo $baris['no'] ?>">HAPUS</a>
        </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

</body>
</html>