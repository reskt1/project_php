<?php
include'koneksi.php';
if(!isset($_GET['Nis'])){
    die('Error:Nis tidak ditemukan.');
}

$nis=$_GET['Nis'];
$query="Delete from siswa where Nis = '$nis'";
$result=mysqli_query($koneksi,$query);

if($result){
        header('Location:index_siswa.php');
    }else{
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