<?php
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/models/ProductModel.php';
require_once __DIR__ . '/../src/controllers/CartController.php';

$model = new ProductModel($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
  $product = $model->find((int)$_POST['product_id']);
  if ($product) {
    CartController::add($product, 1);
  }
  redirect('/public/carrito.php');
}

$products = $model->allActive();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tienda Artesanal</title>
  <link rel="stylesheet" href="/public/assets/css/styles.css">
</head>
<body>
  <header><h1>Tienda Artesanal</h1><a href="/public/carrito.php">Ver carrito</a></header>
  <main class="grid">
    <?php foreach($products as $p): ?>
      <article class="card">
        <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <p><?= htmlspecialchars($p['description']) ?></p>
        <strong><?= money($p['price']) ?></strong>
        <form method="post">
          <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
          <button type="submit">Agregar al carrito</button>
        </form>
      </article>
    <?php endforeach; ?>
  </main>
</body>
</html>