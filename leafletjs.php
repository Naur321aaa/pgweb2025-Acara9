<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KECAMATAN SLEMAN</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<style>
body { 
    font-family: Arial, sans-serif; 
    margin:0; 
    padding:0; 
    background-color:#fff;
}
h1 {
    text-align: center;
    background: linear-gradient(90deg, #FFC0CB, #FF69B4); /* pink muda → pink tua */
    color: #800000; /* teks merah tua */
    padding: 25px 15px;
    border-radius: 15px;
    margin: 15px 10px;
    font-size: 2.2em;
    font-weight: bold;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2); /* bayangan lembut */
    text-shadow: 1px 1px 2px rgba(255,255,255,0.5); /* teks lebih menonjol */
}
#map { 
    height:600px; 
    width:calc(100% - 20px); 
    margin:20px 10px; 
    border: 2px solid #ccc; 
    border-radius:10px;
}
a#input-link { 
    display:inline-block; 
    margin:20px 10px; 
    font-size:20px; 
    font-weight:bold; 
    color:#00008B; 
    text-decoration:underline; 
}
.tombol { 
    padding:5px 10px; 
    text-decoration:none; 
    color:white; 
    border-radius:4px; 
    font-weight:bold; 
    text-align:center; 
}
.edit { background-color:seagreen; }
.hapus { background-color:crimson; }
table { 
    border-collapse:collapse; 
    width:calc(100% - 20px); 
    margin:20px 10px; 
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
th, td { 
    border:1px solid #000; 
    padding:10px; 
    text-align:center; 
}
th { background-color:#f2f2f2; }
p.pesan { 
    color:green; 
    font-weight:bold; 
    margin:15px 10px; 
}
</style>
</head>
<body>

<h1>WEB GIS<br>KECAMATAN SLEMAN</h1>

<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "acara8";

$conn = new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("Koneksi gagal: ".$conn->connect_error);

$sql = "SELECT * FROM data_kecamatan";
$result = $conn->query($sql);

if(isset($_GET['pesan'])) {
    echo "<p style='text-align:center; color:green; font-weight:bold; margin:10px 0;'>".$_GET['pesan']."</p>";
}

// Tombol INPUT di kiri
echo '<a href="input/index.html" id="input-link" onclick="return confirm(\'Anda ingin menginputkan data ini?\');">INPUT</a>';

// Tabel data
if($result->num_rows>0){
    echo "<table>
        <tr>
            <th>Kecamatan</th>
            <th>Longitude</th>
            <th>Latitude</th>
            <th>Luas</th>
            <th>Jumlah Penduduk</th>
            <th colspan='2'>Aksi</th>
        </tr>";

    while($row=$result->fetch_assoc()){
        echo "<tr>
            <td>".$row['kecamatan']."</td>
            <td>".$row['longitude']."</td>
            <td>".$row['latitude']."</td>
            <td>".$row['luas']."</td>
            <td>".$row['jumlah_penduduk']."</td>
            <td><a href='edit/index.php?id=".$row['id']."' class='tombol edit' onclick=\"return confirm('Anda ingin mengedit data ini?');\">Edit</a></td>
            <td><a href='delete.php?id=".$row['id']."' class='tombol hapus' onclick=\"return confirm('Anda ingin menghapus data ini?');\">Hapus</a></td>
        </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='margin:10px;'>0 results</p>";
}

// Marker array
$result->data_seek(0);
$markers = [];
while($row=$result->fetch_assoc()){
    $markers[]=[
        'name'=>$row['kecamatan'],
        'lat'=>$row['latitude'],
        'lng'=>$row['longitude']
    ];
}
$conn->close();
?>

<div id="map"></div>

<script>
var map = L.map('map').setView([-7.75,110.35],11);
var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
    maxZoom:19, attribution:'© OpenStreetMap'
}).addTo(map);
var esri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
    {attribution:'Tiles © Esri'});
var baseMaps = {"OpenStreetMap": osm, "Esri World Imagery": esri};
L.control.layers(baseMaps).addTo(map);

var markers = <?php echo json_encode($markers); ?>;
markers.forEach(function(kec){
    var marker = L.marker([kec.lat,kec.lng]).addTo(map);
    marker.bindPopup("<b>"+kec.name+"</b><br>Latitude: "+kec.lat+"<br>Longitude: "+kec.lng);
});
</script>

</body>
</html>
