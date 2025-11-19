<?php
require "db.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $plan = $conn->real_escape_string($_POST['service']); // "service" inputundan gəlir, amma bazada "plan" kimi saxlanır

    if(empty($name) || empty($email) || empty($plan)){
      $err = "Bütün xanaları doldurun.";
    } else {
      $conn->query("INSERT INTO orders (name, email, plan, status, created_at) 
                    VALUES ('$name', '$email', '$plan', 'pending', NOW())");
      $order_id = $conn->insert_id;
      header("Location: payment.php?id=$order_id");
      exit;
    }
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sifariş et — Tsukikage</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #0b0c10;
            color: #f5f5f5;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin-top: 100px;
            background: rgba(20, 20, 30, 0.9);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(140, 82, 255, 0.3);
        }

        h2 {
            text-align: center;
            color: #c8a9ff;
            margin-bottom: 30px;
            text-shadow: 0 0 10px rgba(147, 98, 255, 0.8);
        }

        .form-control {
            background-color: #15151d;
            border: 1px solid #444;
            color: #fff;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #8f5bff;
            box-shadow: 0 0 10px #8f5bff;
            background-color: #1c1c27;
        }

        .btn-gradient {
            background: linear-gradient(90deg, #5b8def, #8f5bff);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 20px;
            transition: 0.3s;
            width: 100%;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 15px #8f5bff;
        }

        label {
            font-weight: 500;
            margin-top: 10px;
            color: #ddd;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🌙 Sifariş Forması</h2>
    <!-- Form eyni səhifəyə göndərilir -->
    <form action="" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Ad Soyad</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Adınızı daxil edin" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-poçt</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="E-poçt ünvanınızı daxil edin" required>
        </div>
        <div class="mb-3">
            <label for="service" class="form-label">Xidmət növü</label>
            <select class="form-control" id="service" name="service" required>
                <option value="">Xidmət seçin</option>
                <option value="domain">Domain qeydiyyatı</option>
                <option value="hosting">Hosting xidməti</option>
                <option value="design">Web dizayn</option>
            </select>
        </div>
        <button type="submit" class="btn-gradient">Sifariş et</button>
    </form>
</div>

<footer> 
    © 2025 Tsukikage — Gecənin Texnologiyası ✨
</footer>

</body>
</html>
