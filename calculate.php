<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $total = floatval($_POST["total"]);
    $rezept_id = intval($_POST["rezept_id"]);

    // Appliquer la marge de 10% si la recette est Stangenweizbrot
    $stangenweizbrot_id = null;
    $stmt_sw = $pdo->query("SELECT id FROM rezepte WHERE LOWER(name) = 'stangenweizbrot' LIMIT 1");
    if ($row_sw = $stmt_sw->fetch()) {
        $stangenweizbrot_id = $row_sw['id'];
    }
    if ($stangenweizbrot_id && $rezept_id == $stangenweizbrot_id) {
        $total += $total * 0.05; // Ajouter 5% de marge
    }

    // Optionnel : vérifier si on a les champs pour Mischbrot
    $isMischbrot = false;
    if (
        isset(
            $_POST['poids1'], $_POST['quantite1'],
            $_POST['poids2'], $_POST['quantite2'],
            $_POST['poids3'], $_POST['quantite3'],
            $_POST['poids4'], $_POST['quantite4']
        ) &&
        (
            (floatval($_POST['poids1']) > 0 && intval($_POST['quantite1']) > 0) ||
            (floatval($_POST['poids2']) > 0 && intval($_POST['quantite2']) > 0) ||
            (floatval($_POST['poids3']) > 0 && intval($_POST['quantite3']) > 0) ||
            (floatval($_POST['poids4']) > 0 && intval($_POST['quantite4']) > 0)
        )
    ) {
        $isMischbrot = true;
        $total = 0;
        for ($i = 1; $i <= 4; $i++) {
            $poids = floatval($_POST['poids'.$i]);
            $quantite = intval($_POST['quantite'.$i]);
            $total += $poids * $quantite;
        }
        //$total += $total * 0.1; // Ajouter 10% de marge
    }
    }

    // Récupérer les ingrédients principaux
    $sql = "
        SELECT z.name, rz.prozent, z.id as zutat_id
        FROM rezept_zutaten rz
        JOIN zutaten z ON rz.zutat_id = z.id
        WHERE rz.rezept_id = ?
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$rezept_id]);
    $zutaten = $stmt->fetchAll();

    // Récupérer les Quellestuecke
    $sqlQ = "
        SELECT z.name, q.prozent, z.id as zutat_id
        FROM quellestuecke q
        JOIN zutaten z ON q.zutat_id = z.id
        WHERE q.rezept_id = ?
    ";
    $stmtQ = $pdo->prepare($sqlQ);
    $stmtQ->execute([$rezept_id]);
    $quellestuecke = $stmtQ->fetchAll();

    // Fusionner pour le calcul total, mais garder trace des parts propres à chaque section
    $zutaten_map = [];
    foreach ($zutaten as $z) {
        $zutaten_map[$z['zutat_id']] = [
            'name' => $z['name'],
            'prozent_principal' => floatval($z['prozent']),
            'prozent_quellestueck' => 0.0
        ];
    }
    foreach ($quellestuecke as $q) {
        if (isset($zutaten_map[$q['zutat_id']])) {
            $zutaten_map[$q['zutat_id']]['prozent_quellestueck'] += floatval($q['prozent']);
        } else {
            $zutaten_map[$q['zutat_id']] = [
                'name' => $q['name'],
                'prozent_principal' => 0.0,
                'prozent_quellestueck' => floatval($q['prozent'])
            ];
        }
    }

    // Règle spéciale Bauernfladen : surplus d'eau des Quellestuecke (>15L) transféré à la recette principale
    // 1. Trouver l'id de la recette Bauernfladen
    $bauernfladen_id = null;
    $bauernfladen_name = null;
    $stmt_bf = $pdo->query("SELECT id, name FROM rezepte WHERE LOWER(name) = 'bauernfladen' LIMIT 1");
    if ($row_bf = $stmt_bf->fetch()) {
        $bauernfladen_id = $row_bf['id'];
        $bauernfladen_name = $row_bf['name'];
    }
    // 2. Si la recette courante est Bauernfladen, appliquer la règle
    if ($bauernfladen_id && $rezept_id == $bauernfladen_id) {
        // Trouver l'id de l'eau ("Wasser")
        $wasser_id = null;
        foreach ($zutaten_map as $zid => $z) {
            if (strtolower($z['name']) === 'wasser') {
                $wasser_id = $zid;
                break;
            }
        }
        if ($wasser_id !== null) {
            // Calculer la quantité d'eau des Quellestuecke
            $sum_ratio = 0;
            foreach ($zutaten_map as $z) {
                $sum_ratio += ($z['prozent_principal'] + $z['prozent_quellestueck']) / 100;
            }
            $base = $total / $sum_ratio;
            $wasser_quellestueck = $base * ($zutaten_map[$wasser_id]['prozent_quellestueck'] / 100);
            if ($wasser_quellestueck > 15000) {
                $surplus = $wasser_quellestueck - 15000;
                // Transférer le surplus sur la part principale
                $zutaten_map[$wasser_id]['prozent_principal'] += ($surplus / $base) * 100;
                $zutaten_map[$wasser_id]['prozent_quellestueck'] -= ($surplus / $base) * 100;
                // Sécurité : pas de négatif
                if ($zutaten_map[$wasser_id]['prozent_quellestueck'] < 0) $zutaten_map[$wasser_id]['prozent_quellestueck'] = 0;
            }
        }
    }

    $zutaten_final = array_values($zutaten_map);

    $sum_ratio = 0;
    foreach ($zutaten_final as $zutat) {
        $sum_ratio += ($zutat['prozent_principal'] + $zutat['prozent_quellestueck']) / 100;
    }

    if ($sum_ratio == 0) {
        echo json_encode([]);
        exit;
    }

    $base = $total / $sum_ratio;
    $resultat = [];
    $zutaten_principaux = [];
    $zutaten_quellestuecke = [];

    foreach ($zutaten_final as $zutat) {
        // Pour l'affichage principal : uniquement la part principale
        if ($zutat['prozent_principal'] > 0) {
            $menge = $base * ($zutat['prozent_principal'] / 100);
            $zutaten_principaux[] = [
                "name" => $zutat['name'],
                "menge" => round($menge, 2)
            ];
        }
        // Pour l'affichage Quellestuecke : uniquement la part Quellestueck
        if ($zutat['prozent_quellestueck'] > 0) {
            $menge = $base * ($zutat['prozent_quellestueck'] / 100);
            $zutaten_quellestuecke[] = [
                "name" => $zutat['name'],
                "menge" => round($menge, 2)
            ];
        }
        // Pour le résultat total (somme)
        $menge_total = $base * (($zutat['prozent_principal'] + $zutat['prozent_quellestueck']) / 100);
        $resultat[] = [
            "name" => $zutat['name'],
            "menge" => round($menge_total, 2)
        ];
    }

    header('Content-Type: application/json');
    echo json_encode([
        'resultat' => $resultat,
        'zutaten_principaux' => $zutaten_principaux,
        'quellestuecke' => $zutaten_quellestuecke
    ]);

?>