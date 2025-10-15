<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$ekstrakurikuler = [
    [
        'nama' => 'Patroli Keamanan Sekolah',
        'gambar' => 'dokumentasi/pks.png',
        'alt' => 'Patroli Keamanan Sekolah',
        'deskripsi' => 'Adalah suatu organisasi yang merupakan wadah partisipasi bagi para pelajar yang berminat akan pengetahuan khususnya dan lalu lintas pada umumnya.'
    ],
    [
        'nama' => 'Paskibra',
        'gambar' => 'dokumentasi/paskib.png',
        'alt' => 'Paskibra',
        'deskripsi' => 'Kegiatan yang berfokus pada pelatihan baris-berbaris dan pengibaran bendera dalam upacara sekolah. Melatih kedisiplinan, kerja sama, dan rasa cinta tanah air.'
    ],
    [
        'nama' => 'Voli',
        'gambar' => 'dokumentasi/volly.jpeg',
        'alt' => 'Voli',
        'deskripsi' => 'Olahraga yang mengembangkan keterampilan bermain bola voli, melatih kekuatan fisik, teknik, strategi permainan, serta sportivitas dan kerja sama tim.'
    ],
    [
        'nama' => 'Basket',
        'gambar' => 'dokumentasi/basket.png',
        'alt' => 'Basket',
        'deskripsi' => 'Olahraga yang melatih teknik bermain bola basket, kekompakan tim, dan strategi permainan.'
    ],
    [
        'nama' => 'Badminton',
        'gambar' => 'dokumentasi/bulutangkis.png',
        'alt' => 'Badminton',
        'deskripsi' => 'Kegiatan olahraga bulu tangkis yang meningkatkan teknik bermain, kelincahan, dan kebugaran fisik.'
    ],
    [
        'nama' => 'Pendidikan Lingkungan Hidup (PLH)',
        'gambar' => 'dokumentasi/plh.png',
        'alt' => 'Pendidikan Lingkungan Hidup',
        'deskripsi' => 'Kegiatan yang menumbuhkan kepedulian siswa terhadap lingkungan melalui aksi nyata seperti daur ulang dan penghijauan.'
    ],
    [
        'nama' => 'Perisai Diri',
        'gambar' => 'dokumentasi/pd.jpg',
        'alt' => 'Perisai Diri',
        'deskripsi' => 'Ekstrakurikuler bela diri yang mengajarkan teknik pertahanan diri, disiplin, dan pengendalian diri secara fisik maupun mental.'
    ],
    [
        'nama' => 'Palang Merah Remaja (PMI)',
        'gambar' => 'dokumentasi/pmr.png',
        'alt' => 'PMI',
        'deskripsi' => 'Kegiatan yang mengajarkan pertolongan pertama, kepedulian sosial, dan keterampilan di bidang kesehatan.'
    ],
    [
        'nama' => 'Pramuka',
        'gambar' => 'dokumentasi/pramuka.png',
        'alt' => 'Pramuka',
        'deskripsi' => 'Ekstrakurikuler yang membentuk karakter, disiplin, dan keterampilan hidup melalui kegiatan kepramukaan.'
    ],
    [
        'nama' => 'Laskar',
        'gambar' => 'dokumentasi/laskar.png',
        'alt' => 'Laskar',
        'deskripsi' => 'Kegiatan yang menanamkan jiwa kepemimpinan, nasionalisme, dan pembinaan karakter bela negara.'
    ],
    [
        'nama' => 'IRMA (Ikatan Remaja Masjid)',
        'gambar' => 'dokumentasi/irma.png',
        'alt' => 'IRMA',
        'deskripsi' => 'Ekstrakurikuler keagamaan yang membina siswa dalam kegiatan dakwah, ibadah, dan pembinaan akhlak di lingkungan sekolah.'
    ],
    [
        'nama' => 'IT Club',
        'gambar' => 'dokumentasi/itclub.png',
        'alt' => 'IT Club',
        'deskripsi' => 'Ekstrakurikuler teknologi yang mengenalkan siswa pada komputer, coding, desain grafis, dan keterampilan digital lainnya.'
    ],
];

function gambar_ada($path) {
    return file_exists($path) && !empty($path);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ekstrakurikuler Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
 <!-- NAVBAR -->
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

<!-- SECTION EKSTRAKULIKULER -->
<section class="py-3 bg-light" style="background-color: #f8f9fa; font-family: Arial, sans-serif; margin-top: 80px;">
  <div style="background-color: #06947cff; padding: 5px 0; border-radius: 5px; margin: 20px 0 30px;">
    <h2 style="color: white; text-align: center; margin: 0; text-shadow: 0 0 10px #06947cff, 0 0 20px #06947cff, 0 0 30px #06947cff;">
      EKSTRAKULIKULER
    </h2>
  </div>
</section>

    <div class="row g-4 justify-content-center">
      <?php foreach ($ekstrakurikuler as $esk): ?>
        <div class="col-md-4">
          <div class="card text-center h-100">
            <?php if (gambar_ada($esk['gambar'])): ?>
              <img src="<?= htmlspecialchars($esk['gambar']) ?>" alt="<?= htmlspecialchars($esk['alt']) ?>" style="width: 80px; height: auto; margin: 10px auto 0;" />
            <?php else: ?>
              <div style="width: 80px; height: 80px; margin: 10px auto 0; background-color: #ddd; display: flex; align-items: center; justify-content: center;">
                <small>No Image</small>
              </div>
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($esk['nama']) ?></h5>
              <p class="card-text"><?= htmlspecialchars($esk['deskripsi']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <footer class="footer mt-5" style="background-color: #2e2e2e; color: #ffffff; padding: 10px 0 10px;">
    <div class="container"></div>
    <div class="bottom-bar" style="background-color: #111111; text-align: center; color: #cccccc; padding: 10px 0; font-size: 0.9rem;">
      © SMKN 4 Tasikmalaya.<br>
      Designed and Engineered by <b>@Kniahh_2</b>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
