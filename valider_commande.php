<?php
include 'functions.php';
$pdo = pdo_connect_mysql();
check_admin();

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE commandes SET statut='confirmee' WHERE id=?");
    $stmt->execute([$_GET['id']]);
}

header('Location: read_commandes.php');
exit;