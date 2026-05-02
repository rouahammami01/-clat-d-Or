<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();
$msg = '';
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();

    if (!$product) {
        exit('Produit introuvable !');
    }

    if (isset($_GET['confirm'])) {
        if ($_GET['confirm'] === 'yes') {
            $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $msg = 'Produit supprimé avec succès !';
        } else {
            header('Location: read_products.php');
            exit;
        }
    }
} else {
    exit('Aucun ID spécifié !');
}
?>
<?= template_header('Supprimer produit') ?>

<div class="content delete">
  <a href="read_products.php" class="back">← Retour aux produits</a>
  <h2>Supprimer produit #<?= $product['id'] ?></h2>

  <div class="box">
    <?php if ($msg): ?>
      <p style="color:#0f5132;"><?= $msg ?> <a href="read_products.php" style="color:#B47A3A;">← Retour</a></p>
    <?php else: ?>
      <p>Êtes-vous sûr de vouloir supprimer <strong><?= htmlspecialchars($product['name']) ?></strong> ?</p>
      <div class="yesno">
        <a href="delete_product.php?id=<?= $product['id'] ?>&confirm=yes">Oui, supprimer</a>
        <a href="delete_product.php?id=<?= $product['id'] ?>&confirm=no">Non, annuler</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= template_footer() ?>