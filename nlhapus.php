<?php
include 'koneksi.php';
if(!isset ($_GET ['Kode_nilai'])){
    die('Error kode tidak ditemukan');

}
$kode_nilai = $_GET['Kode_nilai'];
$query ="Delete from nilai where Kode_nilai = '$kode_nilai'";
$result=mysqli_query($koneksi, $query);

if($result){
    header ('Location:index_nilai.php');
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
    <title>Hapus Data siswa</title>
</head>
<body>
    
</body>
</html>