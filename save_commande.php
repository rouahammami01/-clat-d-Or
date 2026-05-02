<?php
include 'functions.php';
$pdo = pdo_connect_mysql();

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'msg' => 'Données invalides']);
    exit;
}

$stmt = $pdo->prepare('
    INSERT INTO commandes 
    (order_ref, prenom, nom, tel, adresse, gouvernorat, pay_method, total, statut)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, "attente")
');

$stmt->execute([
    $data['order_ref'],
    $data['prenom'],
    $data['nom'],
    $data['tel'],
    $data['adresse'],
    $data['gouvernorat'],
    $data['pay_method'],
    $data['total']
]);

echo json_encode(['success' => true, 'order_ref' => $data['order_ref']]);