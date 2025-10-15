<?php
// Data profil SMKN 4 Tasikmalaya

$identitas = [
    "Nama Sekolah" => "SMK Negeri 4 Kota Tasikmalaya",
    "NPSN" => "20276063",
    "NSS" => "401327810004",
    "Alamat" => "Jl. Depok RT 02 RW 05, Kel. Sukamenak, Kec. Purbaratu, Kota Tasikmalaya, Jawa Barat",
    "Telepon/Faks" => "(0265) 7528981",
    "Website" => "https://www.smkn4-tsm.sch.id",
    "Email" => "[email protected]",
    "Tahun Berdiri" => "2010",
    "Nomor SK Pendirian" => "420/9/SK-BPPT/2012",
    "Tanggal Pendirian" => "06 Februari 2012",
    "Akreditasi" => "A (Unggul) dengan nilai 92",
    "Luas Tanah" => "13.229 m²",
    "Luas Bangunan" => "2.400 m²",
    "Status Tanah" => "Sertifikat Hak Milik",
    "Status Bangunan" => "Milik Pemerintah Daerah",
];
$sejarah = "SMK Negeri 4 Tasikmalaya didirikan untuk memenuhi kebutuhan masyarakat Kecamatan Purbaratu yang menginginkan adanya SMK Negeri di daerah tersebut. Keinginan ini didorong oleh banyaknya lulusan SLTP yang ingin melanjutkan pendidikan ke jenjang SMK. Dengan dukungan tokoh masyarakat dan pejabat pemerintah setempat, usulan pendirian SMK Negeri di Purbaratu diajukan kepada Pemerintah Kota Tasikmalaya dan Pemerintah Provinsi Jawa Barat. Akhirnya, pada tahun 2010, SMK Negeri 4 Tasikmalaya resmi berdiri dan beroperasi.";
$sejarah = "Sejalan dengan Program Pemerintah dibidang pendidikan Menengah Kejuruan pada saat itu yakni pemerataan akses ditambah pula dengan banyaknya keinginan masyarakat yang mengharapkan adanya SMK Negeri di daerah Kecamatan Purbaratu Kota  Tasikmalaya, terutama untuk menampung tamatan dari SLTP yang ingin melanjutkan ke SMK maka beberapa tokoh masyarakat, unsur pejabat pemerintah di Kecamatan Purbaratu Kota Tasikmalaya mengusulkan kepada pemerintah Kota Tasikmalaya dan Pemerintah Provinsi Jawa Barat, agar berdirinya SMK Negeri di Kecamatan Purbaratu Kota Tasikmalaya.
Setelah melalui perjuangan yang sangat panjang dari berbagai pihak khususnya Disdik Kota Tasikmalaya dan pihak-pihak terkait lainnya sesuai prosedur dan ketentuan yang berlaku pada waktu itu dengan mengucapkan syukur Alhamdulillah akhirnya pada tahun pelajaran 2010/2011 SMK Negeri 4 Tasikmalaya mulai berdiri, pada awalnya membuka Kompetensi Keahlian Teknik Komputer dan Jaringan dengan pendaftar peserta Didik Baru pada waktu itu berjumlah 44 orang. Pada awalnya tempat belajar menumpang di SMP Negeri 17 Kota Tasikmalaya, dan sekolah induknya adalah SMK Negeri 2 Kota Tasikmalaya, Untuk Tenaga pendidik dan Tenaga Kependidikan masih dibantu sepenuhnya oleh kedua sekolah tersebut.";
$visi = "Terwujudnya lulusan yang cerdas, aktif, kompetitif, adaptif dan produktif berlandaskan Iman dan Takwa (CAKAP BERIMTAK)";
$misi = [
    "Menyiapkan sumber daya manusia yang cerdas dan kompeten baik hardskill maupun softskill.",
    "Meningkatkan dan mengembangkan aktivitas serta kreativitas seluruh warga sekolah dalam berbagai kegiatan positif.",
    "Mewujudkan manajemen pengelolaan yang efektif, efisien, transparan, akuntabel, dan layanan prima.",
    "Menumbuhkan dan mengembangkan potensi dan kemampuan sumber daya manusia yang berdaya saing tinggi melalui berbagai kegiatan akademik maupun non-akademik.",
    "Menyelenggarakan berbagai program kegiatan dalam upaya meningkatkan sumber daya manusia yang mampu menyesuaikan dengan perkembangan.",
    "Mengembangkan sarana prasarana dan lingkungan sekolah yang menyenangkan sebagai wadah menumbuhkembangkan daya kreasi dan inovasi untuk menghasilkan produk teknologi tepat guna.",
    "Membangun jiwa wirausaha yang handal melalui pembelajaran Teaching Factory (TEFA) dan Kelas Industri.",
    "Menjalin dan mengembangkan kemitraan dengan industri dan dunia kerja (IDUKA) serta lembaga lainnya yang relevan.",
    "Menanamkan dan membudayakan sikap dan perilaku yang baik pada aktivitas di sekolah maupun dalam kehidupan sehari-hari."
];
$kepala_sekolah = [
    "Nama" => "Kurniawan, S.Pd., M.Pd.",
    "NIP" => "19720809 199702 1 002",
    "Pangkat/Golongan" => "Pembina IV/b",
    "Nomor SK Pengangkatan" => "821.2/Kep.373-BKD/2020",
    "Tanggal Pengangkatan" => "10 Juli 2020"
];
$page = isset($_GET['page']) ? $_GET['page'] : 'identitas';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Profil SMKN 4 Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            padding-top: 70px;
            background-color: #f9f9f9;
        }
        .container-custom {
            max-width: 900px;
            margin: auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        h1, h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }
        nav.page-nav {
            text-align: center;
            margin-bottom: 30px;
        }
        nav.page-nav a {
            margin: 0 12px;
            text-decoration: none;
            color: #2466a9;
            font-weight: 600;
            font-size: 1.1rem;
        }
        nav.page-nav a.active {
            text-decoration: underline;
            color: #124578;
        }
        ul.identitas-list {
            list-style-type: none;
            padding-left: 0;
        }
        ul.identitas-list li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        ul.identitas-list li strong {
            width: 180px;
            display: inline-block;
        }
        ol.misi-list {
            padding-left: 20px;
        }
        ol.misi-list li {
            margin-bottom: 12px;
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

<div class="container-custom">
    <h1>Profil SMKN 4 Tasikmalaya</h1>

    <nav class="page-nav">
        <a href="?page=identitas" class="<?= ($page == 'identitas') ? 'active' : ''; ?>">Identitas Sekolah</a>
        <a href="?page=sejarah" class="<?= ($page == 'sejarah') ? 'active' : ''; ?>">Sejarah</a>
        <a href="?page=visi" class="<?= ($page == 'visi') ? 'active' : ''; ?>">Visi</a>
        <a href="?page=misi" class="<?= ($page == 'misi') ? 'active' : ''; ?>">Misi</a>
        <a href="?page=kepala" class="<?= ($page == 'kepala') ? 'active' : ''; ?>">Kepala Sekolah</a>
    </nav>

    <?php if ($page == 'identitas'): ?>
        <section id="identitas-sekolah">
            <h2>Identitas Sekolah</h2>
            <div class="text-center mt-2"> 
                <img src="dokumentasi/bg.png" alt="Logo Sekolah" style="width: 150px; border-radius: 100%;">
        </div>
            <ul class="identitas-list">
                <?php foreach ($identitas as $key => $value): ?>
                    <li><strong><?= htmlspecialchars($key); ?></strong>: 
                        <?php if($key == "Website"): ?>
                            <a href="<?= htmlspecialchars($value); ?>" target="_blank"><?= htmlspecialchars($value); ?></a>
                        <?php elseif($key == "Email"): ?>
                            <a href="mailto:<?= htmlspecialchars($value); ?>"><?= htmlspecialchars($value); ?></a>
                        <?php else: ?>
                            <?= htmlspecialchars($value); ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

    <?php elseif ($page == 'sejarah'): ?>
        <section id="sejarah">
            <h2>Sejarah Singkat</h2>
            <p><?= htmlspecialchars($sejarah); ?></p>
        </section>

    <?php elseif ($page == 'visi'): ?>
        <section id="visi">
            <h2>Visi</h2>
            <p style="font-weight: 600; font-size: 1.2rem;"><?= htmlspecialchars($visi); ?></p>
        </section>

    <?php elseif ($page == 'misi'): ?>
        <section id="misi">
            <h2>Misi</h2>
            <ol class="misi-list">
                <?php foreach ($misi as $point): ?>
                    <li><?= htmlspecialchars($point); ?></li>
                <?php endforeach; ?>
            </ol>
        </section>

    <?php elseif ($page == 'kepala'): ?>
        <section id="kepala-sekolah">
            <h2>Kepala Sekolah</h2>
            <div class="text-center mt-3">
                <img src="dokumentasi/frofil.jpg" alt="Foto Kepala Sekolah" style="max-width: 220px; border-radius: 15px;">
                <p class="mt-2"><strong>Kurniawan, S.Pd., M.Pd.</strong></p>
            </div>
            <ul class="identitas-list">
                <?php foreach ($kepala_sekolah as $key => $value): ?>
                    <li><strong><?= htmlspecialchars($key); ?></strong>: <?= htmlspecialchars($value); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

    <?php else: ?>
        <p class="text-center text-danger">Halaman tidak ditemukan.</p>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
