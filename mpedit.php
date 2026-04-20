<?php

include 'koneksi.php';

if(!isset($_GET['mata_pelajaran'])){
    die('Error: Kode tidak ditemukan.');
}

$kode_mapel=$_GET['mata_pelajaran'];

$query="Select * From mata_pelajaran where Kode_mapel = '$kode_mapel'";

$result=mysqli_query($koneksi,$query);

$data=mysqli_fetch_assoc($result);

if(!$data){
    die("Data tidak ditemukan");
}

if(isset($_POST['update'])){
    
    $kode_mapel=$_POST['Kode_mapel'];
    $nama_mapel=$_POST['Nama_mapel'];

    $query ="update mata_pelajaran

    set Nama_mapel='$nama_mapel'
    
    where Kode_mapel='$kode_mapel'";
    $result=mysqli_query($koneksi, $query);

    if($result){
        header('Location:index_mapel.php');
    }else{
        echo "Gagal mengupdate data:".mysqli_error($koneksi);
    }

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Edit Nilai</title>
    <style>
        body{
           font-family:'Courier New', Courier, monospace;
            font-size: 20px;
            background-image: url(g/g5.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            background-color: rgba(0,0,0,0.5);
            background-blend-mode: darken;
        }
        div{
            text-align: center;
            margin-bottom: 20px;

        }
        a{
            color:darkgoldenrod
        }
        h2{
            color:white;
        }
        label{
            color:white;
        }
        button{
            height: 40px;
            width: 80px;
            border: none;
            font-size: 15px;
            font-family: 'Courier New', Courier, monospace;
        }
        
    </style>
</head>
<body>
    <div class="container">
    <h2>Edit Data Nilai</h2>
    <form action=""method="post">
        <label>Kode Mapel</label>
        <input type="text" name="Kode_mapel" value="<?=$data['Kode_mapel']?>"readonly><br><br>

        <label>Nama Mapel:</label>
        <input type="text" name="Nama_mapel" value="<?=$data['Nama_mapel']?>"required><br><br>

        
        <button type="submit" name="update">Update</button>
    </form>
    </div>
</body>
</html>
