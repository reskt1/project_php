<?php

include 'koneksi.php';

if(!isset($_GET['Kode_nilai'])){
    die('Error: Kode tidak ditemukan.');
}

$kode_nilai=$_GET['Kode_nilai'];

$query="Select * From nilai where Kode_nilai = '$kode_nilai'";

$result=mysqli_query($koneksi,$query);

$data=mysqli_fetch_assoc($result);

if(!$data){
    die("Data tidak ditemukan");
}

if(isset($_POST['update'])){
    
    $nilai=$_POST['Nilai'];
    

    $query ="update nilai 
    
    set Nilai='$nilai'
    
    where Kode_nilai='$kode_nilai'";
    $result=mysqli_query($koneksi, $query);

    if($result){
        header('Location:index_nilai.php');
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
    <h2>Edit Data Nilai</h2>
    <form action=""method="post">
        <label>Kode Nilai</label>
        <input type="text" name="Kode_nilai" value="<?=$data['Kode_nilai']?>"readonly><br><br>

        <label>NIS:</label>
        <input type="text" name="Nis" value="<?=$data['Nis']?>"readonly><br><br>

        <label>Nilai:</label>
        <input type="number" name="Nilai"value="<?=$data['Nilai']?>"required><br><br>

        <label>Kode Mapel:</label>
        <input type="text" name="kode_mapel"value="<?=$data['kode_mapel']?>"readonly><br><br>

        <button type="submit" name="update">Update</button>
    </form>
    </div>
</body>
</html>