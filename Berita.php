<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$berita = [
    [
        'judul' => 'SMKN 4 Tasikmalaya Bebas Sampah Plastik',
        'tanggal' => 'Selasa, 14 Oktober 2025',
        'gambar' => 'dokumentasi/dokumentasi.jpeg',
        'alt' => 'SMKN 4 Tasikmalaya Bebas Sampah Plastik',
        // ✅ Langsung ke website lokal kamu (bukan file HTML lokal)
        'link' => 'http://127.0.0.1:5500/bebassampah.html'
    ],
    [
        'judul' => 'Kegiatan Botram, Jalan Sehat dan Ekologi',
        'tanggal' => 'Jumat, 10 Oktober 2025',
        'gambar' => 'dokumentasi/jumat ceria.jpeg',
        'alt' => 'Kegiatan Botram Jalan Sehat dan Ekologi',
        'link' => 'https://radartasik.id/kegiatan-botram-jalan-sehat-dan-ekologi-smkn-4-tasikmalaya/'
    ],
    [
        'judul' => 'Siswa SMKN 4 Tasikmalaya Adu Inovasi dan Kreativitas di Expo Creanova',
        'tanggal' => 'Senin, 27 Februari 2023',
        'gambar' => 'dokumentasi/expo.png',
        'alt' => 'Expo Creanova SMKN 4 Tasikmalaya',
        'link' => 'https://radartasik.id/siswa-smkn-4-tasikmalaya-adu-inovasi-dan-kreativitas-di-expo-creanova/'
    ],
    [
        'judul' => 'Sinergi Bagi Negeri, DAM Kerjasama dengan SMKN 4 Tasikmalaya Terapkan KTBSM Sepeda Motor Astra Honda',
        'tanggal' => 'Kamis, 2 Maret 2023',
        'gambar' => 'dokumentasi/kerjasama.png',
        'alt' => 'Kerjasama DAM dan SMKN 4 Tasikmalaya',
        'link' => 'https://jabar.tribunnews.com/2023/03/02/sinergi-bagi-negeri-dam-kerjasama-dengan-smkn-4-tasikmalaya-terapkan-ktbsm-sepeda-motor-astra-honda'
    ],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Berita Terbaru</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f4f7f8;
      color: #333;
      margin: 0;
      padding: 20px;
      background: url('upacra.png') no-repeat center center fixed;
      background-size: cover;
      padding-top: 80px;
    }
    h2 {
      color: #007bff;
      text-align: center;
      margin-bottom: 0.2em;
    }
    p.intro {
      text-align: center;
      margin-top: 0;
      margin-bottom: 2em;
      font-size: 1.1em;
    }
    .berita-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }
    .berita-card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      overflow: hidden;
      width: 300px;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .berita-card:hover {
      transform: scale(1.02);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .berita-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      object-position: center;
    }
    .berita-content {
      padding: 15px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .tanggal {
      font-size: 0.9em;
      color: #777;
      margin-bottom: 10px;
    }
    .judul {
      font-weight: bold;
      margin-bottom: 10px;
      font-size: 1.05em;
      flex-grow: 1;
    }
    .baca {
      color: #007bff;
      text-decoration: none;
      font-size: 0.95em;
      align-self: flex-start;
    }
    .baca:hover {
      text-decoration: underline;
    }
    @media (max-width: 768px) {
      .berita-card {
        width: 90%;
      }
      .berita-card img {
        height: 220px;
      }
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #06947cff;">
  <div class="container">
    <img src="dokumentasi/bg.png" alt="Logo Sekolah" width="40" height="40" />
    <a class="navbar-brand fw-bold" href="#">SMK NEGERI 4 TASIKMALAYA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="Ekstrakulikuler.php">Ekstrakulikuler</a></li>
        <li class="nav-item"><a class="nav-link" href="Profil Sekolah.php">Profil Sekolah</a></li>
        <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="Berita.php">Berita</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="col">
  <h2 class="mb-4 text-center" style="color: white; text-shadow: 0 0 10px #06947cff, 0 0 20px #06947cff, 0 0 30px #0056b8; margin-top: 40px;">
    Berita Terbaru
  </h2>
</div>
<p class="intro">Berita terbaru, cerita inspiratif, dan informasi terkini seputar kegiatan serta prestasi sekolah kami.</p>

<div class="berita-container">
  <?php foreach ($berita as $b): ?>
    <div class="berita-card">
      <a href="<?= htmlspecialchars($b['link']) ?>" target="_blank" rel="noopener noreferrer" style="text-decoration:none; color:inherit;">
        <img src="<?= htmlspecialchars($b['gambar']) ?>" alt="<?= htmlspecialchars($b['alt']) ?>">
        <div class="berita-content">
          <div class="tanggal"><?= htmlspecialchars($b['tanggal']) ?></div>
          <div class="judul"><?= htmlspecialchars($b['judul']) ?></div>
          <div class="baca">Baca Selengkapnya &#x25CB;</div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<footer class="bg-dark text-center text-white py-4 mt-5">
  <div>© SMKN 4 Tasikmalaya.<br>Designed and Engineered by <b>@Kniahh_2</b></div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
