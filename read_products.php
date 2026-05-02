<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();
$stmt = $pdo->query('SELECT * FROM products ORDER BY id ASC');
$products = $stmt->fetchAll();

?>
<?= template_header('Produits') ?>

<div class="content">
  <h2>Gestion des Produits</h2>
  <a href="create_product.php" class="btn-create">+ Ajouter un produit</a>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Image</th>
        <th>Nom</th>
        <th>Badge</th>
        <th>Prix (DT)</th>
        <th>Description</th>
        <th>Créé le</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($products)): ?>
        <tr><td colspan="8" style="text-align:center;color:#999;padding:24px;">Aucun produit trouvé.</td></tr>
      <?php else: ?>
        <?php foreach ($products as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td>
            <?php if ($p['img']): ?>
              <img src="<?= htmlspecialchars($p['img']) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">
            <?php else: ?>
              <span style="font-size:24px;">◈</span>
            <?php endif; ?>
          </td>
          <td><strong><?= htmlspecialchars($p['name']) ?></strong><br><small style="color:#999;"><?= htmlspecialchars($p['sub']) ?></small></td>
          <td><?= $p['badge'] ? '<span class="badge">'.$p['badge'].'</span>' : '—' ?></td>
          <td style="color:#B47A3A;font-weight:500;"><?= number_format($p['price'], 2) ?></td>
          <td style="max-width:180px;font-size:12px;color:#666;"><?= htmlspecialchars(mb_substr($p['description'], 0, 60)) ?>…</td>
          <td style="font-size:12px;color:#888;"><?= $p['created'] ?></td>
          <td>
            <div class="actions">
              <a href="update_product.php?id=<?= $p['id'] ?>" class="btn-edit">Modifier</a>
              <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn-del">Supprimer</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= template_footer() ?>