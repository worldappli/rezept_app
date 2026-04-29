<?php
require "db.php";


$name = $_POST['name'];
$zutaten = $_POST['zutaten'];
$prozent = $_POST['prozent'];
$id = isset($_POST['id']) && $_POST['id'] ? intval($_POST['id']) : null;

// Champs techniques
$fields = [
    'Knetzeit', 'Teigtemperatur', 'Teigruhe', 'Ballengare', 'Backtemperatur',
    'Schwadengabe', 'Backzeit', 'Kerntemperatur', 'Massentemperatur', 'Gewicht'
];
$data = [];
foreach ($fields as $f) {
    $data[$f] = isset($_POST[$f]) ? $_POST[$f] : null;
}

//print_r($_POST);
//exit;

if ($id) {
    $sql = "UPDATE rezepte SET name=?, Knetzeit=?, Teigtemperatur=?, Teigruhe=?, Ballengare=?, Backtemperatur=?, Schwadengabe=?, Backzeit=?, Kerntemperatur=?, Massentemperatur=?, Gewicht=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $name,
        $data['Knetzeit'],
        $data['Teigtemperatur'],
        $data['Teigruhe'],
        $data['Ballengare'],
        $data['Backtemperatur'],
        $data['Schwadengabe'],
        $data['Backzeit'],
        $data['Kerntemperatur'],
        $data['Massentemperatur'],
        $data['Gewicht'],
        $id
    ]);
    $pdo->prepare("DELETE FROM rezept_zutaten WHERE rezept_id=?")->execute([$id]);
} else {
    $sql = "INSERT INTO rezepte (name, Knetzeit, Teigtemperatur, Teigruhe, Ballengare, Backtemperatur, Schwadengabe, Backzeit, Kerntemperatur, Massentemperatur, Gewicht) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $name,
        $data['Knetzeit'],
        $data['Teigtemperatur'],
        $data['Teigruhe'],
        $data['Ballengare'],
        $data['Backtemperatur'],
        $data['Schwadengabe'],
        $data['Backzeit'],
        $data['Kerntemperatur'],
        $data['Massentemperatur'],
        $data['Gewicht']
    ]);
    $id = $pdo->lastInsertId();
}

foreach ($zutaten as $k => $zname) {
    if (!$zname) continue; // Ignore les lignes sans zutat sélectionnée
    // Vérifie si la zutat existe déjà
    $zstmt = $pdo->prepare("SELECT id FROM zutaten WHERE id=?");
    $zstmt->execute([$zname]);
    $zid = $zstmt->fetchColumn();
    if (!$zid) {
        $pdo->prepare("INSERT INTO zutaten (name) VALUES (?)")->execute([$zname]);
        $zid = $pdo->lastInsertId();
    }
    $pdo->prepare("INSERT INTO rezept_zutaten (rezept_id, zutat_id, prozent) VALUES (?, ?, ?)")
        ->execute([$id, $zid, floatval($prozent[$k])]);
}

// Gestion des Quellestuecke
if (!empty($_POST['quellestuecke_nom']) && !empty($_POST['quellestuecke_prozent'])) {
    $quellestuecke_nom = $_POST['quellestuecke_nom'];
    $quellestuecke_prozent = $_POST['quellestuecke_prozent'];
    // Si édition, supprimer les anciens
    if ($id) {
        $pdo->prepare("DELETE FROM quellestuecke WHERE rezept_id=?")->execute([$id]);
    }
    foreach ($quellestuecke_nom as $k => $nom) {
        if (!$nom) continue;
        // Vérifier si la zutat existe déjà (par nom)
        $zstmt = $pdo->prepare("SELECT id FROM zutaten WHERE id=?");
        $zstmt->execute([$nom]);
        $zid = $zstmt->fetchColumn();
        if (!$zid) {
            $pdo->prepare("INSERT INTO zutaten (name) VALUES (?)")->execute([$nom]);
            $zid = $pdo->lastInsertId();
        }
        $pdo->prepare("INSERT INTO quellestuecke (rezept_id, zutat_id, prozent) VALUES (?, ?, ?)")
            ->execute([$id, $zid, floatval($quellestuecke_prozent[$k])]);
    }
}
header("Location: rezepte.php");
exit;
?>