<?php
$servername="localhost";
$username="root";
$password="";
$dbname="acara8";

$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$id=$_GET['id'];
$sql="SELECT * FROM data_kecamatan WHERE id=$id";
$result=$conn->query($sql);
$row=$result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Kecamatan</title></head>
<body>
<h2>Edit Data Kecamatan</h2>
<form action="edit.php" method="post">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
Kecamatan:<br>
<input type="text" name="kecamatan" value="<?php echo $row['kecamatan']; ?>"><br>
Longitude:<br>
<input type="text" name="longitude" value="<?php echo $row['longitude']; ?>"><br>
Latitude:<br>
<input type="text" name="latitude" value="<?php echo $row['latitude']; ?>"><br>
Luas:<br>
<input type="text" name="luas" value="<?php echo $row['luas']; ?>"><br>
Jumlah Penduduk:<br>
<input type="text" name="jumlah_penduduk" value="<?php echo $row['jumlah_penduduk']; ?>"><br><br>
<input type="submit" value="Update">
</form>
</body>
</html>
