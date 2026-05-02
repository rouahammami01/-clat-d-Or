<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();
$msg = '';
if (isset($_GET['id'])) {
    if (!empty($_POST)) {
        $name        = isset($_POST['name'])        ? trim($_POST['name'])        : '';
        $sub         = isset($_POST['sub'])         ? trim($_POST['sub'])         : '';
        $price       = isset($_POST['price'])       ? floatval($_POST['price'])   : 0;
        $img         = isset($_POST['img'])         ? trim($_POST['img'])         : '';
        $badge       = isset($_POST['badge'])       ? trim($_POST['badge'])       : null;
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        $created     = isset($_POST['created'])     ? $_POST['created']           : date('Y-m-d H:i:s');

        if ($badge === '') $badge = null;

        $stmt = $pdo->prepare('UPDATE products SET name=?, sub=?, price=?, img=?, badge=?, description=?, created=? WHERE id=?');
        $stmt->execute([$name, $sub, $price, $img, $badge, $description, $created, $_GET['id']]);
        $msg = 'Produit mis à jour avec succès !';
    }


    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();

    if (!$product) {
        exit('Produit introuvable !');
    }
} else {
    exit('Aucun ID spécifié !');
}
?>
<?= template_header('Modifier produit') ?>

<div class="content update">
  <a href="read_products.php" class="back">← Retour aux produits</a>
  <h2>Modifier produit #<?= $product['id'] ?></h2>

  <form action="update_product.php?id=<?= $product['id'] ?>" method="post">
    <label for="name">Nom du produit</label>
    <label for="sub">Sous-titre</label>
    <input type="text" name="name" id="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    <input type="text" name="sub"  id="sub"  value="<?= htmlspecialchars($product['sub'])  ?>">

    <label for="price">Prix (DT)</label>
    <label for="img">Image (nom du fichier)</label>
    <input type="number" name="price" id="price" value="<?= $product['price'] ?>" min="0" step="0.01">
    <input type="text"   name="img"   id="img"   value="<?= htmlspecialchars($product['img'] ?? '') ?>">

    <label for="badge">Badge (optionnel)</label>
    <label for="created">Date de création</label>
    <input type="text"           name="badge"   id="badge"   value="<?= htmlspecialchars($product['badge'] ?? '') ?>">
    <input type="datetime-local" name="created" id="created" value="<?= date('Y-m-d\TH:i', strtotime($product['created'])) ?>">

    <textarea name="description" id="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

    <input type="submit" value="Enregistrer les modifications">
  </form>

  <?php if ($msg): ?>
    <p class="msg"><?= $msg ?></p>
  <?php endif; ?>
</div>

<?= template_footer() ?>