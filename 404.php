<?php
// 🌙 Tsukikage — bilingual 404 page
$lang = isset($_GET['lang']) && $_GET['lang']==='en' ? 'en' : 'az';
$texts = [
  'az'=>[
    'title'=>'Səhifə tapılmadı | Tsukikage',
    'headline'=>'Bu səhifə ay işığında itmiş görünür 🌙',
    'desc'=>'Axtardığın səhifə tapılmadı. Ola bilsin, köçürülüb və ya silinib.',
    'home'=>'Əsas səhifəyə qayıt'
  ],
  'en'=>[
    'title'=>'Page Not Found | Tsukikage',
    'headline'=>'This page seems lost under the moonlight 🌙',
    'desc'=>'The page you are looking for could not be found. It might have been moved or deleted.',
    'home'=>'Return to Home'
  ]
];
$t = $texts[$lang];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?php echo $t['title']; ?></title>
  <link rel="icon" type="image/png" href="images/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    /* 🌑 Tsukikage 404 Style */
    body {
      background: radial-gradient(circle at 30% 20%, #101020, #050510);
      color: #f1f1f1;
      font-family: 'Poppins', sans-serif;
      overflow: hidden;
      text-align: center;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    .moon404 {
      width: 150px;
      height: 150px;
      background: radial-gradient(circle at 30% 30%, #fff, #ccc 40%, #999 60%, #555 100%);
      border-radius: 50%;
      box-shadow: 0 0 50px rgba(138,92,255,0.4);
      animation: float 5s ease-in-out infinite;
      position: relative;
    }

    .moon404::after {
      content: "";
      position: absolute;
      top: 30px;
      left: 40px;
      width: 25px;
      height: 25px;
      border-radius: 50%;
      background: rgba(0,0,0,0.2);
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-15px); }
    }

    h1 {
      font-size: 2rem;
      text-shadow: 0 0 15px #4f9dff, 0 0 25px #8a5cff;
      margin-top: 30px;
    }

    p {
      color: #aaa;
      max-width: 400px;
      margin: 10px auto 30px;
    }

    a.btn-tsukikage {
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="moon404"></div>
  <h1><?php echo $t['headline']; ?></h1>
  <p><?php echo $t['desc']; ?></p>
  <a href="index.php?lang=<?php echo $lang; ?>" class="btn btn-tsukikage px-4 py-2"><?php echo $t['home']; ?></a>
</body>
</html>
