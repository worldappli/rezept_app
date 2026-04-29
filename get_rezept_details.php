<?php
require 'db.php';
header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    echo json_encode([]);
    exit;
}
$stmt = $pdo->prepare("SELECT Knetzeit, Teigtemperatur, Teigruhe, Ballengare, Backtemperatur, Schwadengabe, Backzeit, Kerntemperatur, Massentemperatur, Gewicht FROM rezepte WHERE id = ?");
$stmt->execute([$id]);
$details = $stmt->fetch(PDO::FETCH_ASSOC);
echo json_encode($details ?: []);
