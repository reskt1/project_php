<?php
include "koneksi.php";
$nilai_query=$koneksi->query
("select nilai.Kode_nilai, siswa.Nama,mata_pelajaran.Nama_mapel,nilai.Nilai 
from nilai 
join siswa on nilai.Nis=siswa.Nis
join mata_pelajaran on nilai.Kode_mapel=mata_pelajaran.Kode_mapel
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Gabungan</title>
    <style>
        /* body{
            font-family:'Courier New', Courier, monospace;
            font-size: 20px;
            background-image: url(g/g2.png);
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
            0%{ transform: translateX(330%);}
            100%{ transform: translateX(-100%);}
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        } */

       :root {
            --primary: #2c3e50; /* abu tua */
            --secondary: #ecf0f1; /* abu terang */
            --accent: #3498db; /* biru */
            --text-dark: #2d3436;
            --text-light: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: var(--secondary);
            color: var(--text-dark);
            background-image: url(g/g333.png);
            background-repeat: no-repeat;
            background-size: cover;
            background-blend-mode: darken;
        }

        header {
            background: var(--primary);
            color: var(--text-light);
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 25px;
            background: #ffffff;
            padding: 14px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            flex-wrap: wrap;
        }

        nav a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }

        nav a:hover {
            background: var(--accent);
            color: #fff;
        }

        .hero {
            text-align: center;
            padding: 70px 20px 40px;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 12px;
            color: var(--primary);
        }

        .hero p {
            font-size: 16px;
            color: #555;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            padding: 30px;
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        .card h3 {
            margin-bottom: 8px;
            font-size: 18px;
            color: var(--primary);
        }

        .card p {
            font-size: 14px;
            color: #555;
            margin-bottom: 12px;
        }

        .card a {
            display: inline-block;
            padding: 8px 14px;
            background: var(--accent);
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .card a:hover {
            background: #217dbb;
        }

        footer {
            text-align: center;
            padding: 16px;
            margin-top: 375px;
            background: var(--primary);
            color: #fff;
            font-size: 14px;
        }

        /* Responsif untuk HP */
        @media (max-width: 600px) {
            .hero h1 {
                font-size: 26px;
            }
            .hero p {
                font-size: 14px;
            }
            nav {
                gap: 12px;
            }
        }
    </style>
</head>
<body>
     <header>
        Sistem Informasi XI RPL 2
    </header>
        <div class="runner">
        <span>Halaman Gabungan Data</span>
            </div>
            <nav>
                
            <a href="index_gabungan.php">Beranda</a>
            <a href="index_gab.php">Halaman Gabungan data</a>
            <a href="index_siswa.php">Halaman Siswa</a>
            <a href="index_nilai.php">Halaman Nilai Siswa</a>
            <a href="index_mapel.php">Halaman Mata Pelajaran</a>
            
        </nav>
            <h2 align='center' >Data Siswa kelas 11 </h2>


    <table align="center" border="1" cellpadding="20" cellspacing="0">
        <thead>
            <tr>
                <th>Kode Nilai</th>
                <th>Nama Siswa</th>
                <th>Mata Pelajaran</th>  
                <th>Nilai</th>
            </tr>
            <thead>
            <?php while($n=$nilai_query->fetch_assoc()){ ?>
                <tr>
                    <td><?=$n['Kode_nilai']; ?></td>
                    <td><?=$n['Nama']; ?></td>
                    <td><?=$n['Nama_mapel']; ?></td>
                    <td><?=$n['Nilai']; ?></td>
                </tr>
            <?php }?>
            </thead>
        </thead>
    </table>
</body>
</html>