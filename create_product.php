<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();
$msg = '';
if (!empty($_POST)) {
    $name        = isset($_POST['name'])        ? trim($_POST['name'])        : '';
    $sub         = isset($_POST['sub'])         ? trim($_POST['sub'])         : 'Or 18 carats';
    $price       = isset($_POST['price'])       ? floatval($_POST['price'])   : 0;
    $img         = isset($_POST['img'])         ? trim($_POST['img'])         : '';
    $badge       = isset($_POST['badge'])       ? trim($_POST['badge'])       : null;
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $created     = isset($_POST['created'])     ? $_POST['created']           : date('Y-m-d H:i:s');
    if ($badge === '') $badge = null;

    $stmt = $pdo->prepare('INSERT INTO products (name, sub, price, img, badge, description, created) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$name, $sub, $price, $img, $badge, $description, $created]);
    $msg = 'Produit créé avec succès !';
}
?>
<?= template_header('Créer produit') ?>

<div class="content update">
  <a href="read_products.php" class="back">← Retour aux produits</a>
  <h2>Ajouter un produit</h2>
  <form action="create_product.php" method="post">
    <label for="name">Nom du produit</label>
    <label for="sub">Sous-titre</label>
    <input type="text" name="name" id="name" placeholder="Éclat Impérial" required>
    <input type="text" name="sub"  id="sub"  placeholder="Or 18 carats" value="Or 18 carats">

    <label for="price">Prix (DT)</label>
    <label for="img">Image (nom du fichier)</label>
    <input type="number" name="price" id="price" placeholder="1850" min="0" step="0.01" required>
    <input type="text"   name="img"   id="img"   placeholder="1.jpg">

    <label for="badge">Badge (optionnel)</label>
    <label for="created">Date de création</label>
    <input type="text"           name="badge"   id="badge"   placeholder="Bestseller / Nouveau / Exclusif">
    <input type="datetime-local" name="created" id="created" value="<?= date('Y-m-d\TH:i') ?>">

    <textarea name="description" id="description" placeholder="Description du produit..."></textarea>

    <input type="submit" value="Créer le produit">
  </form>

  <?php if ($msg): ?>
    <p class="msg"><?= $msg ?></p>
  <?php endif; ?>
</div>

<?= template_footer() ?>