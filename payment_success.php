<?php
require "db.php";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int)$_POST['id'];

    // Demo məqsədi ilə hər zaman uğurlu hesab edilir
    $conn->query("UPDATE orders SET status='approved' WHERE id=$id");

    // Mail bildirişi göndərilir
    $res = $conn->query("SELECT email, name FROM orders WHERE id=$id LIMIT 1");
    if($res && $res->num_rows){
        $r = $res->fetch_assoc();
        $to = $r['email'];
        $subject = "Tsukikage: Sifariş təsdiqləndi";
        $body = "Salam {$r['name']},\nSizin sifarişiniz təsdiqləndi. Sifariş ID: $id\n\nHörmətlə,\nTsukikage 🌙";
        $headers = "From: info@tsukikage.az";
        @mail($to, $subject, $body, $headers);
    }
} else {
    die('Yanlış sorğu');
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="utf-8"/>
    <title>Tsukikage — Ödəniş uğurlu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0b0c10;
            color: #f5f5f5;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            background: rgba(20, 20, 30, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 0 25px rgba(140, 82, 255, 0.3);
        }

        h2 {
            color: #7fff7f;
            text-shadow: 0 0 15px rgba(0, 255, 100, 0.6);
            margin-bottom: 15px;
        }

        p {
            font-size: 1.1rem;
            color: #ccc;
        }

        .btn-gradient {
            background: linear-gradient(90deg, #5b8def, #8f5bff);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 15px #8f5bff;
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
<div class="container" style="max-width:650px; margin-top:100px;">
    <div class="card text-center mx-auto">
        <h2>✅ Ödəniş uğurludur!</h2>
        <p>Sifarişiniz təsdiqləndi.</p>
        <p><strong>Sifariş ID:</strong> <?= htmlspecialchars($id) ?></p>
        <a class="btn-gradient mt-3" href="index.php">🏠 Ana səhifəyə qayıt</a>
    </div>
</div>

<footer> 
    © 2025 Tsukikage — Gecənin Texnologiyası ✨
</footer>
</body>
</html>
