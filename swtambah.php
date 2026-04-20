<?php

include 'koneksi.php';
if(isset($_POST['simpan'])){
    $nis=$_POST['Nis'];
    $nama=$_POST['Nama'];
    $alamat=$_POST['Alamat'];
    $jenis_kelamin=$_POST['Jenis_kelamin'];
    $telepon=$_POST['Telepon'];
    $kelas=$_POST['Kelas'];
    $query="insert into siswa(Nis,Nama,Alamat,Jenis_kelamin,Telepon,Kelas)
    values ('$nis','$nama','$alamat','$jenis_kelamin','$telepon','$kelas')";

    $result=mysqli_query($koneksi,$query);

    if($result){
        header("Location:index_siswa.php");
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
            background-image: url(g/g3.png);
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
        <label>NIS:</label>
        <input type="text" name="Nis"require><br><br>
        <label>Nama:</label>
        <input type="text" name="Nama"require><br><br>
        <label>Alamat:</label>
        <textarea name="Alamat" require></textarea><br><br>
        <label >Jenis Kelamin:</label>
        <select name="Jenis_kelamin" require>
            <option value="-">-</option>
            <option value="L">L</option>
            <option value="P">P</option>
        </select>
        <br><br>
        <label>Telepone:</label>
        <input type="text" name="Telepon"require><br><br>
        <label>Kelas:</label>
        <input type="text" name="Kelas"require><br><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>
    </div>
</body>
</html>