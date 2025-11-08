<?php
$id=$_GET['id'];

$servername="localhost";
$username="root";
$password="";
$dbname="acara8";

$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$sql="DELETE FROM data_kecamatan WHERE id=$id";

if($conn->query($sql)===TRUE){
    header("Location: leafletjs.php?pesan=Data Berhasil Dihapus");
    exit;
}else{
    echo "Error: ".$conn->error;
}
$conn->close();
?>
