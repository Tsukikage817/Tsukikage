<?php
require 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $message = $conn->real_escape_string($_POST['message']);
  if(empty($name)||empty($email)||empty($message)){ echo '⚠️ Bütün xanaları doldurun.'; exit; }
  $sql = "INSERT INTO messages (name,email,message) VALUES ('$name','$email','$message')";
  if($conn->query($sql)){
    @mail('info@tsukikage.az','Yeni mesaj - Tsukikage',"Ad: $name\nEmail: $email\nMesaj:\n$message","From: $email");
    echo '✅ Mesaj göndərildi.';
  } else {
    echo '❌ Xəta: '. $conn->error;
  }
} else {
  // simple contact form
?>
<!DOCTYPE html>
<html lang="az">
<head>
  <meta charset="utf-8"/>
  <title>Tsukikage - Əlaqə</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0b0c10;
      color: #f5f5f5;
      font-family: 'Poppins', sans-serif;
    }

    .container {
      max-width: 700px;
      margin-top: 100px;
    }

    .card {
      background: rgba(20, 20, 30, 0.95);
      border: none;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 0 25px rgba(140, 82, 255, 0.25);
    }

    h3 {
      text-align: center;
      color: #c8a9ff;
      margin-bottom: 30px;
      text-shadow: 0 0 10px rgba(147, 98, 255, 0.8);
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #fff;
      border-radius: 10px;
      transition: all 0.3s;
    }

    .form-control:focus {
      border-color: #8f5bff;
      box-shadow: 0 0 10px #8f5bff;
      background-color: rgba(255, 255, 255, 0.1);
    }

    .btn-gradient {
      background: linear-gradient(90deg, #5b8def, #8f5bff);
      border: none;
      color: #fff;
      font-weight: 600;
      border-radius: 10px;
      padding: 12px;
      transition: 0.3s;
      width: 100%;
    }

    .btn-gradient:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 15px #8f5bff;
    }

    footer {
      text-align: center;
      margin-top: 50px;
      color: #777;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="card p-4 mx-auto">
      <h3>📨 Əlaqə</h3>
      <form method="POST">
        <div class="mb-3">
          <input class="form-control" name="name" placeholder="Adınız" required>
        </div>
        <div class="mb-3">
          <input class="form-control" type="email" name="email" placeholder="E-poçt" required>
        </div>
        <div class="mb-3">
          <textarea class="form-control" name="message" rows="5" placeholder="Mesajınız..."></textarea>
        </div>
        <button class="btn-gradient">Göndər ✉️</button>
      </form>
    </div>
  </div>

  <footer>© 2025 Tsukikage — Gecənin Texnologiyası ✨</footer>
</body>
</html>
<?php } ?>
