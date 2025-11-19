<?php
require "db.php";

// ID al və yoxla
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Yanlış ID göndərilib!");
}

// Sifarişi tap
$res = $conn->query("SELECT * FROM orders WHERE id = $id");
if (!$res || $res->num_rows === 0) {
    die("Sifariş tapılmadı!");
}

$order = $res->fetch_assoc();

// Plan adlarını və qiymətləri müəyyən et
$plan_prices = [
    'domain' => ['name' => 'Domain qeydiyyatı', 'price' => 10],
    'hosting' => ['name' => 'Hosting xidməti', 'price' => 25],
    'design' => ['name' => 'Web dizayn', 'price' => 50]
];

// Əgər plan siyahıda yoxdursa, səhv mesajı ver
if (!isset($plan_prices[$order['plan']])) {
    die("Naməlum plan növü!");
}

// Plan məlumatını dəyişənlərə ayır
$plan_name = $plan_prices[$order['plan']]['name'];
$amount = $plan_prices[$order['plan']]['price'];
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="utf-8" />
    <title>Tsukikage - Ödəniş</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0b0c10;
            color: #f5f5f5;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            background: rgba(20, 20, 30, 0.95);
            color: #fff;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(140, 82, 255, 0.3);
        }
        label {
            font-weight: 500;
            color: #ddd;
        }
        .btn-success {
            background: linear-gradient(90deg, #5b8def, #8f5bff);
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 15px #8f5bff;
        }
    </style>
</head>
<body>
<div class="container" style="max-width:700px; margin-top:60px;">
  <div class="card p-4 mx-auto">
    <h4 class="text-center text-primary mb-3">💳 Tsukikage Ödəniş Səhifəsi (Demo)</h4>

    <p><b>Sifariş ID:</b> <?= htmlspecialchars($order['id']) ?></p>
    <p><b>Plan:</b> <?= htmlspecialchars($plan_name) ?> — <b><?= htmlspecialchars($amount) ?> AZN</b></p>

    <form method="POST" action="payment_success.php">
      <input type="hidden" name="id" value="<?= htmlspecialchars($order['id']) ?>">
      <div class="mb-3">
        <label>Kart nömrəsi</label>
        <input class="form-control" name="card" maxlength="19" placeholder="1111 2222 3333 4444" required>
      </div>

      <div class="row">
        <div class="col">
          <label>Ay</label>
          <input class="form-control" name="month" placeholder="MM" required>
        </div>
        <div class="col">
          <label>İl</label>
          <input class="form-control" name="year" placeholder="YY" required>
        </div>
        <div class="col">
          <label>CVV</label>
          <input class="form-control" name="cvv" maxlength="3" placeholder="123" required>
        </div>
      </div>

      <button class="btn btn-success w-100 mt-3">Ödəniş et (Demo)</button>
    </form>

    <hr>
    <p class="small text-muted text-center">
      Qeyd: Bu demo ödəniş forması real bank ilə bağlı deyil.<br>
      Gələcəkdə Stripe, İyzico və ya Portmanat inteqrasiyası əlavə ediləcəkdir.
    </p>
  </div>
</div>
</body>
</html>
