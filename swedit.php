<?php

include 'koneksi.php';

if(!isset($_GET['Nis'])){
    die('Error:Nis tidak ditemukan.');
}

$nis=$_GET['Nis'];

$query="Select * From siswa where Nis = '$nis'";

$result=mysqli_query($koneksi,$query);

$data=mysqli_fetch_assoc($result);

if(!$data){
    die("Data tidak ditemukan");
}

if(isset($_POST['update'])){
    $nama=$_POST['Nama'];
    $alamat=$_POST['Alamat'];
    $jenis_kelamin=$_POST['Jenis_kelamin'];
    $telepon=$_POST['Telepon'];
    $kelas=$_POST['Kelas'];

    $query ="update siswa set
    Nama='$nama',
    Alamat='$alamat',
    Jenis_kelamin='$jenis_kelamin',
    Telepon='$telepon',
    Kelas='$kelas'
    where Nis='$nis'";
    $result=mysqli_query($koneksi, $query);

    if($result){
        header('Location:index_siswa.php');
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
    <title>Edit Siswa</title>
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
    <h2>Edit Data Siswa</h2>
    <form action=""method="post">
        <label>NIS:</label>
        <input type="text" name="Nis" value="<?=$data['Nis']?>"readonly><br><br>

        <label>Nama:</label>
        <input type="text" name="Nama"value="<?=$data['Nama']?>"required><br><br>

        <label>Alamat:</label>
        <textarea name="Alamat" required><?=$data['Alamat']?></textarea><br><br>

        <label >Jenis Kelamin:</label>
        <select name="Jenis_kelamin">
            <option value="L" <?=($data['Jenis_kelamin']=='L')?'selected':''?>>L</option>
            <option value="P" <?=($data['Jenis_kelamin']=='P')?'selected':''?>>P</option>
        </select>
        <br><br>

        <label>Telepone:</label>
        <input type="text" name="Telepon"value="<?=$data['Telepon']?>"><br><br>

        <label>Kelas:</label>
        <input type="text" name="Kelas"value="<?=$data['Kelas']?>"><br><br>

        <button type="submit" name="update">Update</button>
    </form>
    </div>
</body>
</html>