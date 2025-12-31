<?php
include 'koneksi.php';
$query = "SELECT * FROM `data-siswa` "; 
$hasil = mysqli_query($koneksi, $query); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK AL MAARIF BUMIAYU</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary: #2a9445;
            --dark: #1e1e1e;
            --light: #f9f9f9;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        /* --- HEADER & NAV --- */
        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .brand img {
            width: 60px;
            height: auto;
        }

        .brand-text h1 {
            font-size: 1.4rem;
            margin: 0;
            color: var(--primary);
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
            justify-content: center;
        }

        nav a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
            text-transform: uppercase;
        }

        nav a:hover {
            color: var(--primary);
        }

        /* --- MAIN CONTENT --- */
        .content {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .about-section {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            margin-bottom: 40px;
        }

        .about-section h2 {
            color: var(--primary);
            margin-bottom: 20px;
        }

        /* --- GALLERY --- */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .gallery-item {
            overflow: hidden;
            border-radius: 15px;
            height: 200px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        /* --- FOOTER --- */
        footer {
            background: var(--dark);
            color: white;
            padding: 40px 20px;
            text-align: center;
            margin-top: 60px;
        }

        .tiktok-footer-link {
            color: white;
            text-decoration: none;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .tiktok-footer-link i {
            font-size: 3rem;
        }

        .tiktok-footer-link:hover {
            color: #ff0050;
            text-shadow: 0 0 10px rgba(255, 0, 80, 0.5);
        }

        @media (max-width: 600px) {
            nav ul { gap: 10px; }
            nav a { font-size: 0.8rem; }
        }
    </style>
</head>
<body>

    <header>
        <div class="brand">
            <img src="smk.jpeg" alt="Logo SMK">
            <div class="brand-text">
                <h1>SMK AL-MAARIF</h1>
                <small>KALIWADAS - BUMIAYU</small>
            </div>
        </div>
        
        <nav>
            <ul>
                <li><a href="index2.php">RPL</a></li>
                <li><a href="index4.php">TSM</a></li>
                <li><a href="index5.php">AKL</a></li>
                <li><a href="index6.php">Ekskul</a></li>
                <li><a href="index7.php">Kontak</a></li>
                <li><a href="index8.php">Tentang</a></li>
            </ul>
        </nav>
    </header>

    <div class="content">
        
        <section class="about-section">
            <h2>Tentang Sekolah Kami</h2>
            <p>
                SMK Al-Maarif Bumiayu merupakan lembaga pendidikan kejuruan yang berdedikasi untuk mencetak generasi unggul, terampil, dan berakhlak mulia. Dengan fasilitas modern dan tenaga pendidik profesional, kami siap mengantarkan siswa menuju dunia kerja maupun jenjang pendidikan yang lebih tinggi.
            </p>
            <h2>visi dan misi smk</h2>
            <p>
                meningkatkan minat siswa untuk belaja
        </section>

        <h2 style="text-align:center; margin-bottom: 20px;">Galeri Kegiatan</h2>
        <div class="gallery-grid">
            <div class="gallery-item"><img src="wa.jpeg" alt="Kegiatan SMK"></div>
            <div class="gallery-item"><img src="rpl.jpg" alt="Fasilitas SMK"></div>
            <div class="gallery-item"><img src="image.jpeg" alt="Siswa SMK"></div>
            <div class="gallery-item"><img src="images.jpg" alt="Lingkungan SMK"></div>
        </div>

    </div>

    <footer>
        <a href="https://www.tiktok.com/@smkalmaarifbumiayu" target="_blank" class="tiktok-footer-link">
            <i class="fa-brands fa-tiktok"></i>
            <strong>@smkalmaarifbumiayu</strong>
        </a>
        <p style="margin-top: 20px; opacity: 0.6; font-size: 0.8rem;">
            &copy; 2024 SMK Al-Maarif. All Rights Reserved.
        </p>
    </footer>

</body>
</html>