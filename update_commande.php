<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();
$msg = '';

if (isset($_GET['id'])) {
    if (!empty($_POST)) {
        $prenom      = trim($_POST['prenom']      ?? '');
        $nom         = trim($_POST['nom']         ?? '');
        $tel         = trim($_POST['tel']         ?? '');
        $adresse     = trim($_POST['adresse']     ?? '');
        $gouvernorat = trim($_POST['gouvernorat'] ?? '');
        $pay_method  = trim($_POST['pay_method']  ?? '');
        $total       = floatval($_POST['total']   ?? 0);
        $statut      = trim($_POST['statut']      ?? 'attente');

        $stmt = $pdo->prepare('
            UPDATE commandes
            SET prenom=?, nom=?, tel=?, adresse=?, gouvernorat=?, pay_method=?, total=?, statut=?
            WHERE id=?
        ');
        $stmt->execute([$prenom, $nom, $tel, $adresse, $gouvernorat, $pay_method, $total, $statut, $_GET['id']]);
        $msg = 'Commande mise à jour avec succès !';
    }

    $stmt = $pdo->prepare('SELECT * FROM commandes WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $commande = $stmt->fetch();

    if (!$commande) {
        exit('Commande introuvable !');
    }
} else {
    exit('Aucun ID spécifié !');
}
?>
<?= template_header('Modifier commande') ?>

<div class="content update">
  <a href="read_commandes.php" class="back">← Retour aux commandes</a>
  <h2>Modifier commande #<?= $commande['id'] ?></h2>

  <form action="update_commande.php?id=<?= $commande['id'] ?>" method="post">

    <label for="prenom">Prénom</label>
    <label for="nom">Nom</label>
    <input type="text" name="prenom" id="prenom" value="<?= htmlspecialchars($commande['prenom']) ?>" required>
    <input type="text" name="nom"    id="nom"    value="<?= htmlspecialchars($commande['nom'])    ?>" required>

    <label for="tel">Téléphone</label>
    <label for="adresse">Adresse</label>
    <input type="text" name="tel"     id="tel"     value="<?= htmlspecialchars($commande['tel'])     ?>">
    <input type="text" name="adresse" id="adresse" value="<?= htmlspecialchars($commande['adresse']) ?>">

    <label for="gouvernorat">Gouvernorat</label>
    <label for="pay_method">Paiement</label>
    <select name="gouvernorat" id="gouvernorat">
      <?php foreach (['Tunis','Ariana','Ben Arous','Manouba','Nabeul','Bizerte','Sousse','Monastir','Sfax','Kairouan','Gabès','Medenine'] as $g): ?>
        <option <?= $commande['gouvernorat'] === $g ? 'selected' : '' ?>><?= $g ?></option>
      <?php endforeach; ?>
    </select>
    <select name="pay_method" id="pay_method">
      <option value="d17"  <?= $commande['pay_method'] === 'd17'  ? 'selected' : '' ?>>D17</option>
      <option value="cod"  <?= $commande['pay_method'] === 'cod'  ? 'selected' : '' ?>>Livraison</option>
      <option value="vir"  <?= $commande['pay_method'] === 'vir'  ? 'selected' : '' ?>>Virement</option>
    </select>

    <label for="total">Total (DT)</label>
    <label for="statut">Statut</label>
    <input type="number" name="total" id="total" value="<?= $commande['total'] ?>" step="0.01" min="0">
    <select name="statut" id="statut">
      <option value="attente"   <?= $commande['statut'] === 'attente'   ? 'selected' : '' ?>>En attente</option>
      <option value="confirmee" <?= $commande['statut'] === 'confirmee' ? 'selected' : '' ?>>Confirmée</option>
      <option value="livree"    <?= $commande['statut'] === 'livree'    ? 'selected' : '' ?>>Livrée</option>
      <option value="annulee"   <?= $commande['statut'] === 'annulee'   ? 'selected' : '' ?>>Annulée</option>
    </select>

    <input type="submit" value="Enregistrer les modifications">
  </form>

  <?php if ($msg): ?>
    <p class="msg"><?= $msg ?></p>
  <?php endif; ?>
</div>

<?= template_footer() ?>