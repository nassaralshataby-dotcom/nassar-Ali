<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>محلات أبو علي الشاطبي لبيع القات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4fdf4; font-family: 'Cairo', sans-serif; }
        .product-card { border: none; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.08); overflow: hidden; }
        .price-text { color: #198754; font-size: 1.5rem; font-weight: 800; }
        .btn-wa { background: #25D366; color: white; border-radius: 50px; font-weight: bold; }
    </style>
</head>
<body>
<div class="bg-success text-white py-4 text-center mb-5 shadow">
    <h1>🌿 محلات أبو علي الشاطبي 🌿</h1>
    <p>أفضل أنواع القات اليمني نصلكم أينما كنتم</p>
</div>
<div class="container">
    <div class="row g-4">
        <?php 
        $res = $conn->query("SELECT * FROM products");
        while($item = $res->fetch_assoc()): ?>
        <div class="col-md-4">
            <div class="card product-card text-center p-3 bg-white">
                <img src="uploads/<?= $item['image_url'] ?>?v=<?= time() ?>" class="card-img-top rounded-4" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h3 class="fw-bold"><?= $item['name'] ?></h3>
                    <p class="price-text"><?= number_format($item['price']) ?> <small>ريال</small></p>
                    <a href="https://wa.me/967772113292?text=طلب: <?= $item['name'] ?>" class="btn btn-wa btn-lg w-100 shadow-sm">
                        اطلب الآن (واتساب)
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>