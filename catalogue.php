<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();
$stmt = $pdo->query('SELECT * FROM products ORDER BY id ASC');
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Éclat d'Or — Catalogue</title>
  <link rel="stylesheet" href="catalogue.css">
</head>

<body>
  <nav>
    <div class="logo">Éclat <span>d'</span>Or</div>
    <ul class="nav-links">
      <li><a href="index.html">Accueil</a></li>
      <li><a href="commande.html">Commande</a></li>
    </ul>
    <button class="cart-btn" onclick="window.location.href='commande.html'">
      Panier (<span id="cart-count">0</span>) — Commander →
    </button>
  </nav>

  <section class="catalogue">
    <div class="section-header">
      <p class="eyebrow">Notre sélection</p>
      <h2>Bagues de prestige</h2>
    </div>
    <div class="products-grid" id="products-grid">
      <?php foreach ($products as $p): ?>
        <div class="card">
          <div class="card-img">
            <img src="<?= htmlspecialchars($p['img'] ?? '') ?>" alt="<?= htmlspecialchars($p['name']) ?>"
              onerror="this.parentElement.innerHTML='<span class=card-img-fallback>◈</span>'">
          </div>
          <div class="card-body">
            <?php if ($p['badge']): ?>
              <span class="badge">
                <?= htmlspecialchars($p['badge']) ?>
              </span>
            <?php endif; ?>
            <p class="card-name">
              <?= htmlspecialchars($p['name']) ?>
            </p>
            <p class="card-sub">
              <?= htmlspecialchars($p['sub']) ?>
            </p>
            <?php if ($p['description']): ?>
              <p class="card-desc">
                <?= htmlspecialchars($p['description']) ?>
              </p>
            <?php endif; ?>
            <p class="card-price">
              <?= number_format($p['price'], 2, ',', ' ') ?> DT
            </p>
            <button class="btn-add" onclick='addToCart(<?= json_encode([
              "id" => $p['id'],
              "name" => $p['name'],
              "price" => (float) $p['price']
            ]) ?>)'>Ajouter au panier</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="toast" id="toast"></div>
  <script src="catalogue.js"></script>
</body>

</html>