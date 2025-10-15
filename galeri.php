<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <title>Galeri SMKN4 Tasikmalaya</title>
</head>
<body style="background: url('upacra.png') no-repeat center center fixed; background-size: cover;">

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

<section class="py-5">
  <div class="container">
    <div class="row">
      <div class="col">
        <h2 class="mb-4 text-center" style="color: white; text-shadow: 0 0 10px #06947cff, 0 0 20px #06947cff, 0 0 30px #0056b8; margin-top: 40px;">
          GALERI SEKOLAH SMKN4 TASIKMALAYA
        </h2>
      </div>
    </div>

    <div class="card mb-5">
      <img src="dokumentasi/yey.JPG" class="card-img-top" alt="..." />
      <div class="card-body"></div>
    </div>

    <div class="row g-4" id="gallery">
      <?php
        $gambar_awal = [
          'job fair.JPG', 'jop1.JPG', 'job2.JPG', 'job3.JPG',
          'UPACARA.jpg', 'tumpeng.JPG', 'jalan.JPG', 'toic.JPG',
          'smk.JPG', 'merah putih.jpg'
        ];

        foreach ($gambar_awal as $gambar) {
          $file_path = 'dokumentasi/' . $gambar;
          if (file_exists($file_path)) {
            echo '<div class="col-md-3">
                    <div class="card">
                      <img src="' . $file_path . '" class="img-fluid" style="height: 200px; object-fit: cover;" alt="' . pathinfo($gambar, PATHINFO_FILENAME) . '" />
                    </div>
                  </div>';
          } else {
            echo '<div class="col-md-3">
                    <div class="card bg-danger text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                      Gambar tidak ditemukan: ' . htmlspecialchars($gambar) . '
                    </div>
                  </div>';
          }
        }

        $gambar_tambahan = [
          ['src' => 'mpls.JPG', 'alt' => 'MPLS'],
          ['src' => 'mopk.JPG', 'alt' => 'MOPK'],
          ['src' => 'senam.JPG', 'alt' => 'Senam'],
          ['src' => 'mbg.jpg', 'alt' => 'MBG'],
        ];

        if (!empty($gambar_tambahan)) {
          foreach ($gambar_tambahan as $gambar) {
            $file_path = 'dokumentasi/' . $gambar['src'];
            if (file_exists($file_path)) {
              echo '<div class="col-md-3">
                      <div class="card">
                        <img src="' . $file_path . '" class="img-fluid" style="height: 200px; object-fit: cover;" alt="' . htmlspecialchars($gambar['alt']) . '" />
                      </div>
                    </div>';
            } else {
              echo '<div class="col-md-3">
                      <div class="card bg-danger text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                        Gambar tidak ditemukan: ' . htmlspecialchars($gambar['src']) . '
                      </div>
                    </div>';
            }
          }
        } else {
          echo '<p class="text-white text-center">Tidak ada gambar tambahan yang tersedia.</p>';
        }
      ?>
    </div>
  </div>
</section>
<footer class="bg-dark text-center text-white py-4 mt-5">
  <div>© SMKN 4 Tasikmalaya.<br>Designed and Engineered by <b>@Kniahh_2</b></div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
