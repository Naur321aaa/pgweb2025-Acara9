<?php
$id=$_POST['id'];
$kecamatan=$_POST['kecamatan'];
$longitude=$_POST['longitude'];
$latitude=$_POST['latitude'];
$luas=$_POST['luas'];
$jumlah_penduduk=$_POST['jumlah_penduduk'];

$servername="localhost";
$username="root";
$password="";
$dbname="acara8";

$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$sql="UPDATE data_kecamatan SET 
kecamatan='$kecamatan',
longitude=$longitude,
latitude=$latitude,
luas=$luas,
jumlah_penduduk=$jumlah_penduduk
WHERE id=$id";

if($conn->query($sql)===TRUE){
    header("Location: ../leafletjs.php?pesan=Data Berhasil Diedit");
    exit;
}else{
    echo "Error: ".$conn->error;
}
$conn->close();
?>
