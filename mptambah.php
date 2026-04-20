<?php

include 'koneksi.php';
if(isset($_POST['simpan'])){
    $kode_mapel=$_POST['Kode_mapel'];
    $nama_mapel=$_POST['Nama_mapel'];
    $query="insert into mata_pelajaran(Kode_mapel, Nama_mapel)
    values ('$kode_mapel', '$nama_mapel')";

    $result=mysqli_query($koneksi,$query);

    if($result){
        header("Location:index_mapel.php");
    }else{
        echo "Gagal menambahkan data:".mysqli_error($koneksi);
    }
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Tambah Siswa</title>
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
    <h2>Tambah Data Siswa</h2>
    <form action=""method="post">
        <label>Kode Mapel:</label>
        <input type="text" name="Kode_mapel"require><br><br>
        <label>Nama Mapel:</label>
        <input type="text" name="Nama_mapel"require><br><br>
        
        <button type="submit" name="simpan">Simpan</button>
    </form>
    </div>
</body>
</html>