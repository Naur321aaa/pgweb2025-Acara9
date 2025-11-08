<?php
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

$sql="INSERT INTO data_kecamatan (kecamatan, longitude, latitude, luas, jumlah_penduduk)
VALUES ('$kecamatan',$longitude,$latitude,$luas,$jumlah_penduduk)";

if($conn->query($sql)===TRUE){
    header("Location: ../leafletjs.php?pesan=Data Berhasil Diinputkan");
    exit;
}else{
    echo "Error: ".$conn->error;
}
$conn->close();
?>
