<?php
// 🌙 Tsukikage — bilingual system (az/en)
$lang = isset($_GET['lang']) && $_GET['lang']==='en' ? 'en' : 'az';
$texts = [
  'az'=>[
    'title'=>'Tsukikage | Domain, Hosting və Web Dizayn',
    'hero'=>'Gecənin Texnologiyası ilə Tanış Ol ✦',
    'subhero'=>'Sürətli, təhlükəsiz və göz oxşayan veb həllər. Gecənin sakitliyindən ilham almışıq.',
    'start'=>'Başla',
    'order'=>'Sifariş et',
    'track'=>'Sifarişi izləmək',
    'services'=>'Xidmətlərimiz',
    'about'=>'Biz kimik?',
    'desc'=>'Biz Tsukikage komandası olaraq, müasir veb dizayn, domen və hosting həlləri təqdim edirik. Məqsədimiz texnologiyanın gözəlliyini sadəlikdə göstərməkdir.'
  ],
  'en'=>[
    'title'=>'Tsukikage | Domain, Hosting and Web Design',
    'hero'=>'Discover the Technology of the Night ✦',
    'subhero'=>'Fast, secure and stunning web solutions. Inspired by the calm of the night.',
    'start'=>'Get Started',
    'order'=>'Order',
    'track'=>'Track Order',
    'services'=>'Our Services',
    'about'=>'Who We Are',
    'desc'=>'At Tsukikage, we create elegant and modern digital solutions — where technology meets art under the moonlight.'
  ]
];
$t = $texts[$lang];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo $t['title']; ?></title>
  <link rel="icon" type="image/png" href="images/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- 🌌 Animated Background -->
  <div class="stars"></div>
  <div class="twinkling"></div>
  <div class="moon"></div>

  <!-- 🌙 Navbar -->
  <nav class="navbar navbar-dark tsukikage-navbar fixed-top">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="index.php" class="navbar-brand">
        <img src="images/tsukikage_wordmark.svg" alt="Tsukikage Logo" style="height:45px;">
      </a>
      <div class="d-flex gap-2">
        <a class="btn btn-tsukikage" href="order.php"><?php echo $t['order']; ?></a>
        <a class="btn btn-tsukikage" href="client/track.php"><?php echo $t['track']; ?></a>
        <a class="btn btn-lang" href="?lang=az">AZ</a>
        <a class="btn btn-lang" href="?lang=en">EN</a>
      </div>
    </div>
  </nav>

  <!-- 🌠 Hero -->
  <section class="hero d-flex flex-column justify-content-center align-items-center text-center">
    <h1 class="display-5 fw-bold glow-text"><?php echo $t['hero']; ?></h1>
    <p class="lead text-secondary mt-3"><?php echo $t['subhero']; ?></p>
    <a href="order.php" class="btn btn-tsukikage mt-4 px-5 py-2"><?php echo $t['start']; ?></a>
  </section>

  <!-- 🌑 About -->
  <section class="about py-5 text-center text-light">
    <div class="container">
      <h2 class="mb-4"><?php echo $t['about']; ?></h2>
      <p class="w-75 mx-auto text-secondary"><?php echo $t['desc']; ?></p>
    </div>
  </section>

  <!-- 💠 Services -->
  <section class="services py-5">
    <div class="container text-center">
      <h2 class="text-light mb-5"><?php echo $t['services']; ?></h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="service-card">
            <div class="icon">🌐</div>
            <h4>Domain</h4>
            <p>İstədiyin domaini qeyd et və onlayn varlığını formalaşdır.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="service-card">
            <div class="icon">☁️</div>
            <h4>Hosting</h4>
            <p>Yüksək performanslı və təhlükəsiz hosting infrastrukturu.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="service-card">
            <div class="icon">🎨</div>
            <h4>Web Dizayn</h4>
            <p>Minimal, zərif və “ay işığı” stilində saytlar.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 🌘 Footer -->
  <footer class="text-center text-secondary py-4 small">
    <p>© 2025 Tsukikage — Gecənin Texnologiyası 🌙</p>
    <p><a href="mailto:info@tsukikage.com" class="text-secondary text-decoration-none">info@tsukikage.com</a></p>
  </footer>

</body>
</html>
