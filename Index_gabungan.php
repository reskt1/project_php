<?php
include "koneksi.php";
$nilai_query=$koneksi->query
("SELECT nilai.Kode_nilai, siswa.Nama, mata_pelajaran.Nama_mapel, nilai.Nilai 
FROM nilai 
JOIN siswa ON nilai.Nis=siswa.Nis
JOIN mata_pelajaran ON nilai.Kode_mapel=mata_pelajaran.Kode_mapel");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - XI RPL 2</title>
    <style>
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

    <nav>
        <a href="index_gab.php">Halaman Gabungan</a>
        <a href="index_siswa.php">Halaman Siswa</a>
        <a href="index_nilai.php">Halaman Nilai</a>
        <a href="index_mapel.php">Halaman Mata Pelajaran</a>
    </nav>

    <section class="hero">
        <h1>Selamat Datang di Web XI RPL 2</h1>
        <p>Website ini menampilkan informasi data siswa, nilai, dan mata pelajaran secara lengkap.</p>
    </section>

    <section class="menu-container">
        <div class="card">
            <h3>Data Gabungan</h3>
            <p>Lihat data lengkap siswa, nilai, dan mapel.</p>
            <a href="index_gab.php">Lihat</a>
        </div>
        <div class="card">
            <h3>Data Siswa</h3>
            <p>Informasi siswa kelas XI RPL 2.</p>
            <a href="index_siswa.php">Lihat</a>
        </div>
        <div class="card">
            <h3>Data Nilai</h3>
            <p>Cek nilai siswa berdasarkan mata pelajaran.</p>
            <a href="index_nilai.php">Lihat</a>
        </div>
        <div class="card">
            <h3>Mata Pelajaran</h3>
            <p>Daftar mata pelajaran yang diajarkan.</p>
            <a href="index_mapel.php">Lihat</a>
        </div>
    </section>

    <footer>
        &copy; 2025 XI RPL 2 | Dibuat oleh Resky
    </footer>
</body>
</html>
