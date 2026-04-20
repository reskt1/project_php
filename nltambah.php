<?php

include 'koneksi.php';
if(isset($_POST['simpan'])){
    $kode_nilai=$_POST['Kode_nilai'];
    $nis=$_POST['Nis'];
    $nilai=$_POST['Nilai'];
    $kode_mapel=$_POST['kode_mapel'];
    $query="insert into nilai(Kode_nilai,Nis,Nilai,kode_mapel)
    values ('$kode_nilai','$nis','$nilai','$kode_mapel')";

    $result=mysqli_query($koneksi,$query);

    if($result){
        header("Location:index_nilai.php");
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
            background-image: url(g/g4.jpg);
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
        <label>Kode Nilai:</label>
        <input type="text" name="Kode_nilai"require><br><br>
        <label>Nis:</label>
        <input type="text" name="Nis"require><br><br>
        <label>Nilai:</label>
        <input type="text" name="Nilai"require><br><br>
        <label>Kode Mapel:</label>
        <input type="text" name="kode_mapel"require><br><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>
    </div>
</body>
</html>