<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "db.php";
header('Content-Type: application/json');


if (!isset($_POST['name']) || trim($_POST['name']) === '') {
    echo json_encode(['success' => false, 'message' => 'Name erforderlich']);
    exit;
}
$name = trim($_POST['name']);
$einheit = isset($_POST['einheit']) && $_POST['einheit'] ? $_POST['einheit'] : 'g';

// Prüfen, ob die Zutat schon existiert
$stmt = $pdo->prepare("SELECT id FROM zutaten WHERE name = ?");
$stmt->execute([$name]);
if ($id = $stmt->fetchColumn()) {
    echo json_encode(['success' => true, 'id' => $id, 'name' => $name, 'exists' => true]);
    exit;
}
// Neue Zutat einfügen
$stmt = $pdo->prepare("INSERT INTO zutaten (name, einheit) VALUES (?, ?)");
$stmt->execute([$name, $einheit]);
$id = $pdo->lastInsertId();
echo json_encode(['success' => true, 'id' => $id, 'name' => $name, 'exists' => false]);
exit;
