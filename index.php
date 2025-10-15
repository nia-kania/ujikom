<?php
$currentPage = "Beranda";
$menuNav = [
    ['label' => 'Beranda', 'url' => 'index.php'],
    ['label' => 'Ekstrakulikuler', 'url' => 'Ekstrakulikuler.php'],
    ['label' => 'Profil Sekolah', 'url' => 'Profil Sekolah.php'],
    ['label' => 'Galeri', 'url' => 'galeri.php'],
    ['label' => 'Berita', 'url' => 'Berita.php'],
];
$galleryImages = [
    ['src' => 'dokumentasi/yey.JPG', 'alt' => 'Galeri Utama', 'isMain' => true],
    ['src' => 'dokumentasi/UPACARA.jpg', 'alt' => 'UPACARA'],
    ['src' => 'dokumentasi/tumpeng.JPG', 'alt' => 'Tumpeng'],
    ['src' => 'dokumentasi/jalan.JPG', 'alt' => 'Jalan'],
    ['src' => 'dokumentasi/job3.JPG', 'alt' => 'Job Fair'],
    ['src' => 'dokumentasi/mpls.JPG', 'alt' => 'MPLS'],
    ['src' => 'dokumentasi/mopk.JPG', 'alt' => 'MOPK'],
    ['src' => 'dokumentasi/senam.JPG', 'alt' => 'Senam'],
    ['src' => 'dokumentasi/mbg.jpg', 'alt' => 'MBG'],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Website Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #06947cff;">
  <div class="container">
    <img src="dokumentasi/bg.png" alt="" width="40" height="40" />
    <a class="navbar-brand fw-bold" href="#">SMK NEGERI 4 TASIKMALAYA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php foreach($menuNav as $menu): ?>
          <?php
          $activeClass = ($menu['label'] == $currentPage) ? "active" : "";
          ?>
          <li class="nav-item">
            <a class="nav-link <?= $activeClass ?>" href="<?= $menu['url'] ?>"><?= $menu['label'] ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>

<br /><br /><br />

<section id="newsletter" class="container mb-5">
  <form>
    <div class="card bg-dark text-white text-center">
      <img src="dokumentasi/alamm.jpeg" alt="card" class="img-fluid" />
    </div>
  </form>
</section>

<section id="about" class="py-5 bg-light rounded-3 shadow-sm">
  <div class="container text-center">
    <h2 class="fw-bold">Sekolah Pusat Keunggulan</h2>
  </div>

  <div class="row mt-5 align-items-center">
    <div class="col-md-3 text-center">
      <h5><strong>Sambutan</strong><br/><a href="#" class="text-primary text-decoration-none">Kepala Sekolah</a></h5>
      <div class="mt-3 mx-auto" style="max-width: 220px; overflow: hidden; border-radius: 15px;">
        <img src="dokumentasi/frofil.jpg" alt="Kepala Sekolah" class="img-fluid rounded" />
      </div>
    </div>
    <div class="col-md-9 text-start">
      <h4><strong>Kurniawan S.Pd, M.Pd</strong></h4>
      <ul>Assalamualaikum Warahmatullahi Wabarakatuh</p>
      <ul>Segala puji dan syukur kita panjatkan kehadirat Allah SWT, semoga kita semua ada dalam lindungan-Nya. Dan atas perkenan-Nya pula kami dapat menghadirkan website SMK Negeri 4 Tasikmalaya ini.</ul>
      <ul>Kami berharap dengan adanya website di SMK Negeri 4 Tasikmalaya ini para pengunjung dapat mengenal lebih jauh tentang sekolah kami sehingga dapat mempererat tali silaturrahmi antara sekolah dengan masyarakat demi kemajuan kita bersama.</ul>
      <ul>Tiada gading yang tak retak, website kami ini masih dalam proses pengembangan, masih banyak kekurangan yang harus kami perbaiki. Kritik dan sarannya yang membangun sangat kami harapkan untuk pengembangan ke depan.</ul>
      <ul>Akhirnya, saya mengucapkan terimakasih yang sebesar-besarnya kepada semua pihak yang tidak dapat disebutkan satu segala bantuan dan persatu atas fasilitasnya yang telah diberikan semoga semua yang kita lakukan bermanfaat bagi masyarakat.</ul>
      <ul>Wassalamu'alaikum Warahmatullahi Wabarakatuh.</ul>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 text-center">
        <div class="mb-4">
          <img src="dokumentasi/guru.png" alt="Gedung SMKN 4 Tasikmalaya" class="img-fluid rounded shadow" style="max-width: 400px;" />
         </div>

        <div>
          <img src="dokumentasi/siswa.jpeg" alt="Gedung SMKN 4 Tasikmalaya" class="img-fluid rounded shadow" style="max-width: 400px;" />
          
        </div>
      </div>

      <div class="col-md-6">
        <h4>Sejarah Singkat</h4>
        <p>
          SMK NEGERI 4 Tasikmalaya {Sekolah Pusat Keunggulan} merupakan sekolah menengah kejuruan yang berkomitmen dalam mencetak lulusan yang kompeten, berkarakter, dan siap bersaing di dunia kerja maupun melanjutkan pendidikan ke jenjang yang lebih tinggi. Smkn 4 berdiri sejak "6 Februari 2012"
        </p>

        <h4>Visi</h4>
        <p>
          Terwujudnya lulusan yang cerdas, aktif, kompetitif, adaptif dan produktif berlandaskan iman dan takwa (CAKAP BERIMTAK).
        </p>

        <h4>Misi</h4>
        <ul>
          <li>Menyiapkan Sumber Daya Manusia yang cerdas dan kompeten baik hardskill maupun softskill.</li>
          <li>Meningkatkan dan mengembangkan aktifitas serta kreatifitas seluruh warga sekolah dalam berbagai kegiatan positif.</li>
          <li>Mewujudkan manajemen pengelolaan yang efektif, efesien, transparan, akuntabel dan layanan prima.</li>
          <li>Menumbuhkan dan mengembangkan potensi dan kemampuan Sumber Daya Manusia yang berdaya saing tinggi melalui berbagai kegiatan akademik maupun non akademik.</li>
          <li>Menyelenggarakan berbagai program kegiatan dalam upaya meningkatkan Sumber Daya Manusia yang mampu menyesuaikan dengan perkembangan.</li>
          <li>Mengembangkan sarana prasarana dan lingkungan sekolah yang menyenangkan sebagai wadah menumbuhkembangkan daya kreasi dan inovasi untuk menghasilkan produk teknologi tepat guna.</li>
          <li>Membangun jiwa wirausaha yang handal melalui pembelajaran Teaching Factory (TEFA) dan Kelas Industri.</li>
          <li>Menjalin dan mengembangkan kemitraan dengan Industri dan Dunia Kerja (IDUKA) serta lembaga lainnya yang relevan.</li>
          <li>Menanamkan dan membudayakan sikap dan perilaku yang baik pada aktivitas di sekolah maupun dalam kehidupan sehari-hari.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-light">
  <div class="container">
    <div class="row">
      <div class="col">
        <h2 class="mb-4 text-center">Galeri Sekolah</h2>
      </div>
    </div>
    
    <?php 
    foreach($galleryImages as $img):
      if(isset($img['isMain']) && $img['isMain']):
    ?>
      <div class="card mb-5">
        <img src="<?= $img['src'] ?>" class="card-img-top" alt="<?= $img['alt'] ?>">
        <div class="card-body"></div>
      </div>
    <?php 
      endif;
    endforeach; 
    ?>

    <div class="row g-4">
      <?php foreach($galleryImages as $img): ?>
        <?php if(!isset($img['isMain'])): ?>
          <div class="col-md-3">
            <div class="card">
              <img src="<?= $img['src'] ?>" class="img-fluid" style="height: 200px; object-fit: cover;" alt="<?= $img['alt'] ?>" />
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="container my-4">
  <div class="d-flex justify-content-center shadow rounded overflow-hidden">
    <div class="text-white flex-fill p-3 d-flex flex-column align-items-center rounded-start" style="background-color: #06947cff;">
      <i class="bi bi-person-circle mb-2" style="font-size: 1.8rem;"></i>
      <strong>82 Orang</strong>
      <small class="text-small">Guru / Pendidik</small>
    </div>
    <div class="text-white flex-fill p-3 d-flex flex-column align-items-center border-start border-white" style="background-color: #06947cff;">
      <i class="bi bi-people-fill mb-2" style="font-size: 1.8rem;"></i>
      <strong>1500 Orang</strong>
      <small class="text-small">Siswa</small>
    </div>
    <div class="text-white flex-fill p-3 d-flex flex-column align-items-center border-start border-white" style="background-color: #06947cff;">
      <i class="bi bi-person-badge-fill mb-2" style="font-size: 1.8rem;"></i>
      <strong>10 Orang</strong>
      <small class="text-small">Staf TU</small>
    </div>
    <div class="text-white flex-fill p-3 d-flex flex-column align-items-center rounded-end border-start border-white" style="background-color: #06947cff;">
      <i class="bi bi-lightbulb-fill mb-2" style="font-size: 1.8rem;"></i>
      <strong>12</strong>
      <small class="text-small">Ekstrakurikuler</small>
    </div>
  </div>
</div>

<div class="container py-5" style="background-color: #ffc0cb;"> 
  <div class="row justify-content-center align-items-center text-center">
    <div class="col-md-4 p-4">
      <img src="dokumentasi/kania.jpg" alt="Nia Kania" 
           class="img-fluid rounded-circle border border-3 border-success shadow-lg mx-auto" 
           style="width: 220px; height: 220px; object-fit: cover;">
    </div>
    <div class="col-md-8 p-4 text-start text-md-start"> 
      <h3 class="fw-bold text-success">Ucapan Penutup 🌸</h3>
      <p class="mb-3">
        “Akhirnya website ini selesai juga, yeay! 🎉 Walaupun dikerjain dengan penuh semangat
        (plus sedikit drama wkwk 😅). Semoga bapak/ibu dan teman-teman semua suka
        dan puas dengan apa yang Nia buat. Kalau ada masukan, jangan sungkan yaa biar
        tambah kece lagi. Arigatou! 💖”
      </p>
      <h6 class="fw-bold text-muted">—Nia Kania</h6>
      <div class="mt-3">
        <a href="https://wa.me/6285860256842" target="_blank" class="btn btn-success px-4 rounded-pill shadow-sm">
          <i class="bi bi-whatsapp"></i> Hubungi Nia
        </a>
      </div>
    </div>

  </div>
</div>
<footer class="footer mt-5" style="background-color: #06947cff; color: #ffffff; padding: 40px 0 20px;">
  <div class="container">
    <div class="row text-start">
      <div class="col-md-4 mb-4">
        <h5 style="font-weight: bold; margin-bottom: 20px;">Hubungi Kami</h5>
        <p><strong>SMKN 4 Tasikmalaya.</strong><br>
        Jl Depok Kel. Sukamenak Kec. Purbaratu<br>
        Kota Tasikmalaya 46196.</p>
        <p><i class="bi bi-telephone-fill"></i> +62265312059</p>
        <p><i class="bi bi-envelope-fill"></i> info@smkn4-tsm.sch.id</p>
      </div>

      <div class="col-md-4 mb-4">
        <h5 style="font-weight: bold; margin-bottom: 20px;">Media Sosial</h5>
        <p><i class="bi bi-facebook"></i> <a href="https://www.facebook.com/4smkn/?locale=id_ID" target="_blank" style="color: #ffffff; text-decoration: none;">Facebook</a></p>
        <p><i class="bi bi-music-note"></i> <a href="https://www.tiktok.com/discover/smkn-4-tasikmalaya-viral" target="_blank" style="color: #ffffff; text-decoration: none;">TikTok</a></p>
        <p><i class="bi bi-youtube"></i> <a href="https://www.youtube.com/channel/UC9WmS4sPok-9bAmRF1ZXrrg" target="_blank" style="color: #ffffff; text-decoration: none;">YouTube</a></p>
        <p><i class="bi bi-twitter"></i> <a href="https://x.com/search?q=%23smkn4padalarang&src=hashtag_click&f=user" target="_blank" style="color: #ffffff; text-decoration: none;">Twitter</a></p>
        <p><i class="bi bi-instagram"></i> <a href="https://www.instagram.com/smkn4tsmofficial/" target="_blank" style="color: #ffffff; text-decoration: none;">Instagram</a></p>
      </div>

      <div class="col-md-4 mb-4">
        <h5 style="font-weight: bold; margin-bottom: 20px;">Link Eksternal</h5>
        <p><a href="https://sekolah.data.kemendikdasmen.go.id/index.php/chome/profil/db9cc202-81ae-4913-945c-10000e40e3b1" style="color: #ffffff; text-decoration: none;">Kemdikbud</a></p>
        <p><a href="https://dapo.kemendikdasmen.go.id/sekolah/88C1EAB7D23D6A8BFF61" style="color: #ffffff; text-decoration: none;">Dapodikdasmen</a></p>
        <p><a href="https://www.smkn4-tsm.sch.id/" style="color: #ffffff; text-decoration: none;">PSMK</a></p>
        <p><a href="https://dapo.kemendikdasmen.go.id/sekolah/88C1EAB7D23D6A8BFF61" style="color: #ffffff; text-decoration: none;">Disdik Jabar</a></p>
      </div>
    </div>
  </div>
</footer>

<!-- Bagian credit footer dengan JARAK tambahan -->
<div class="bg-dark text-center text-white py-4" style="margin-top: 30px;">
  <div>© SMKN 4 Tasikmalaya.<br>Designed and Engineered by <b>@Kniahh_2</b></div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
