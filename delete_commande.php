<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();
$msg = '';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM commandes WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $commande = $stmt->fetch();

    if (!$commande) {
        exit('Commande introuvable !');
    }

    if (isset($_GET['confirm'])) {
        if ($_GET['confirm'] === 'yes') {
            $stmt = $pdo->prepare('DELETE FROM commandes WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $msg = 'Commande supprimée avec succès !';
        } else {
            header('Location: read_commandes.php');
            exit;
        }
    }
} else {
    exit('Aucun ID spécifié !');
}
?>
<?= template_header('Supprimer commande') ?>

<div class="content delete">
  <a href="read_commandes.php" class="back">← Retour aux commandes</a>
  <h2>Supprimer commande #<?= $commande['id'] ?></h2>

  <div class="box">
    <?php if ($msg): ?>
      <p style="color:#0f5132;">
        <?= $msg ?> <a href="read_commandes.php" style="color:#B47A3A;">← Retour</a>
      </p>
    <?php else: ?>
      <p>Êtes-vous sûr de vouloir supprimer la commande de
        <strong><?= htmlspecialchars($commande['prenom'].' '.$commande['nom']) ?></strong>
        — Réf. <span style="color:#B47A3A;"><?= htmlspecialchars($commande['order_ref']) ?></span> ?
      </p>
      <div class="yesno">
        <a href="delete_commande.php?id=<?= $commande['id'] ?>&confirm=yes">Oui, supprimer</a>
        <a href="delete_commande.php?id=<?= $commande['id'] ?>&confirm=no">Non, annuler</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= template_footer() ?>