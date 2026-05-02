<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();

$stmt = $pdo->query('SELECT * FROM commandes ORDER BY created DESC');
$commandes = $stmt->fetchAll();
?>
<?= template_header('Commandes') ?>

<div class="content">
  <h2>Gestion des Commandes</h2>
  

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Réf.</th>
        <th>Client</th>
        <th>Téléphone</th>
        <th>Gouvernorat</th>
        <th>Paiement</th>
        <th>Total (DT)</th>
        <th>Statut</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($commandes)): ?>
        <tr><td colspan="10" style="text-align:center;color:#999;padding:24px;">Aucune commande trouvée.</td></tr>
      <?php else: ?>
        <?php foreach ($commandes as $c): 
          $statutClass = str_replace([' ', 'é'], ['', 'e'], strtolower($c['statut']));
        ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td style="color:#B47A3A;font-size:12px;"><?= htmlspecialchars($c['order_ref']) ?></td>
          <td><strong><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?></strong><br><small style="color:#999;font-size:11px;"><?= htmlspecialchars($c['adresse']) ?></small></td>
          <td><?= htmlspecialchars($c['tel']) ?></td>
          <td><?= htmlspecialchars($c['gouvernorat']) ?></td>
          <td style="text-transform:uppercase;font-size:12px;"><?= htmlspecialchars($c['pay_method']) ?></td>
          <td style="color:#B47A3A;font-weight:500;"><?= number_format($c['total'], 2) ?></td>
          <td><span class="statut <?= $statutClass ?>"><?= $c['statut'] ?></span></td>
          <td style="font-size:11px;color:#888;"><?= $c['created'] ?></td>
          <td><div class="actions">
            <a href="update_commande.php?id=<?= $c['id'] ?>" class="btn-edit">Modifier</a>
              <a href="delete_commande.php?id=<?= $c['id'] ?>" class="btn-del">Supprimer</a>
              <?php if ($c['statut'] === 'attente'): ?>
                <a href="valider_commande.php?id=<?= $c['id'] ?>" class="btn-val">Valider</a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= template_footer() ?>