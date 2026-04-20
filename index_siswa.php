<?php
include'koneksi.php';
$query="select * from siswa";
$result=mysqli_query($koneksi,$query);
if(!$result){
    die("query gagal: ".mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Web Data Siswa</title>
    <style>
        body{
           font-family:'Courier New', Courier, monospace;
            font-size: 20px;
            background-image: url(g/g3.png);
            background-repeat: no-repeat;
            background-size: cover;
            background-color: rgba(0,0,0,0.5);
            background-blend-mode: darken;
            margin: 0;
            padding:24px;
        }
        .runner{
            border:1px solid #e5e7eb;
            background:#fff;
            border-radius:12px;
            padding:12px;
            overflow: hidden;
            white-space:nowrap;
        }
        .runner span{
            display:inline-block;
            transform:translateX(100%);
            animation:run 10s linear infinite;
            font-size: 30px;
        }
        @keyframes run{
            0%{ transform: translateX(460%);}
            100%{ transform: translateX(-100%);}
        }
         nav{
            margin-top: 24px;
            border-radius: 25px;
            background:#1f2937;
            padding:12px 24px;
            display:flex;
            gap:16px;
        }
        nav a{
            color:#fff;
            text-decoration:none;
            padding:8px 16px;
            border-radius:8px;
            transition:background .2s;
        }
        nav a:hover{
            background:#374151;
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
        th{
            color:white;
        }
        td{
            color:white;
        }
    </style>
</head>
<body>
    <div class="runner">
        <span>Halaman Siswa</span>
    </div>
    <nav>
        
        <a href="index_gabungan.php">Beranda</a>
        <a href="index_gab.php">Halaman Gabungan data</a>
        <a href="index_siswa.php">Halaman Siswa</a>
        <a href="index_nilai.php">Halaman Nilai Siswa</a>
        <a href="index_mapel.php">Halaman Mata Pelajaran</a>
        
    </nav>
    <h2 align='center' >Data Siswa</h2>

    <div>
    <a href="swtambah.php" class="button">Tambah</a>
    </div>

    <table align='center' border= "1" cellpadding="20" cellpasing="0">
        <thead>
            <tr>
                <th>Nis</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0):?>
            <?php while ($row=mysqli_fetch_assoc($result)):?>
                <tr>
                    <td><?=$row['Nis'] ?></td>
                    <td><?=$row['Nama'] ?></td>
                    <td><?=$row['Alamat'] ?></td>
                    <td><?=$row['Jenis_kelamin'] ?></td>
                    <td><?=$row['Telepon'] ?></td>
                    <td><?=$row['Kelas'] ?></td>

                    <td class="action">
                        <a href="swedit.php?Nis=<?=$row['Nis']?>" class="edit">Edit</a>
                        <a href="swhapus.php?Nis=<?=$row['Nis']?>" class="delete" onclick="return confirm ('apakah yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">Tidak ada data siswa.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>