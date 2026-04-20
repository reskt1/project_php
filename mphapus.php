<?php
include 'koneksi.php';
if(!isset ($_GET ['mata_pelajaran'])){
    die('Error kode tidak ditemukan');

}
$kode_mapel = $_GET['mata_pelajaran'];
$query ="Delete from mata_pelajaran where Kode_mapel = '$kode_mapel'";
$result=mysqli_query($koneksi, $query);

if($result){
    header ('Location:index_mapel.php');
}
else{
    echo "Gagal menghapus data:".mysqli_error($koneksi);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Mata pelajaran</title>
</head>
<body>
    
</body>
</html>