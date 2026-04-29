<?php require "db.php"; ?>
<?php include "header.php"; ?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Rezept Rechner</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap Dark Theme CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #181a1b;
            color: #f1f1f1;
            min-height: 100vh;
        }
        .card {
            background-color: #23272b;
            border: none;
        }
        .form-control, .form-select {
            background-color: #23272b;
            color: #f1f1f1;
            border: 1px solid #343a40;
        }
        .form-control:focus, .form-select:focus {
            background-color: #23272b;
            color: #fff;
            border-color: #495057;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        a, a:visited {
            color: #66bfff;
        }
        .result {
            margin-top: 20px;
            font-size: 1.2rem;
        }
        .logo {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
    </style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
</head>
<body>
<div id="export-btns" class="text-end my-3" style="display:none;">
    <button id="export-pdf" type="button" class="btn btn-outline-danger me-2"><i class="bi bi-file-earmark-pdf"></i> Exporter PDF</button>
    <button id="export-excel" type="button" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Exporter Excel</button>
</div>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-0">
            <div class="card shadow p-4">
                <div class="text-center logo">🥖</div>
                <h2 class="text-center mb-4 text-primary">Rezept Rechner</h2>
                <div class="mb-3">
                    <label for="rezept_id" class="form-label text-secondary">Rezept auswählen:</label>
                    <select id="rezept_id" class="form-select">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM rezepte ORDER BY name ASC");
                        while($r = $stmt->fetch()) {
                            echo "<option value='{$r['id']}'>" . htmlspecialchars($r['name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div id="single-fields">
                    <div class="mb-3">
                        <label for="poids_unitaire" class="form-label text-secondary">Stückgewicht des Brotes (g):</label>
                        <input type="number" id="poids_unitaire" class="form-control" value="0" min="1" step="any">
                    </div>
                    <div class="mb-3">
                        <label for="quantite" class="form-label text-secondary">Anzahl Brote :</label>
                        <input type="number" id="quantite" class="form-control" value="0" min="1">
                    </div>
                </div>
                <div id="mischbrot-fields" style="display:none;">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Stückgewicht 1 (g):</label>
                            <input type="number" class="form-control" id="poids1" value="2500" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 1 :</label>
                            <input type="number" class="form-control" id="quantite1" value="0" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Stückgewicht 2 (g):</label>
                            <input type="number" class="form-control" id="poids2" value="1200" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 2 :</label>
                            <input type="number" class="form-control" id="quantite2" value="0" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Stückgewicht 3 (g):</label>
                            <input type="number" class="form-control" id="poids3" value="600" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 3 :</label>
                            <input type="number" class="form-control" id="quantite3" value="0" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Stückgewicht 4 (g):</label>
                            <input type="number" class="form-control" id="poids4" value="320" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 4 :</label>
                            <input type="number" class="form-control" id="quantite4" value="0" min="1">
                        </div>
                    </div>
                </div>
                <div id="roggenbrot-fields" style="display:none;">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Stückgewicht 1 (g):</label>
                            <input type="number" class="form-control" id="roggen_poids1" value="3300" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 1 :</label>
                            <input type="number" class="form-control" id="roggen_quantite1" value="0" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Stückgewicht 2 (g):</label>
                            <input type="number" class="form-control" id="roggen_poids2" value="1200" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 2 :</label>
                            <input type="number" class="form-control" id="roggen_quantite2" value="0" min="1">
                        </div>
                    </div>
                </div>
                <div id="hefe-quarkteig-fields" style="display:none;">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Striezel (g):</label>
                            <input type="number" class="form-control" id="hefe_poids1" value="2500" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 1 :</label>
                            <input type="number" class="form-control" id="hefe_quantite1" value="0" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Streusel (g):</label>
                            <input type="number" class="form-control" id="hefe_poids2" value="2000" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 2 :</label>
                            <input type="number" class="form-control" id="hefe_quantite2" value="0" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Binnenstich (g):</label>
                            <input type="number" class="form-control" id="hefe_poids3" value="1600" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 3 :</label>
                            <input type="number" class="form-control" id="hefe_quantite3" value="0" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Zucker Kuchen (g):</label>
                            <input type="number" class="form-control" id="hefe_poids4" value="1800" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 4 :</label>
                            <input type="number" class="form-control" id="hefe_quantite4" value="0" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Schlemmer Hörschen (g):</label>
                            <input type="number" class="form-control" id="hefe_poids5" value="6000" min="1" step="any">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary">Anzahl Brote 5 :</label>
                            <input type="number" class="form-control" id="hefe_quantite5" value="0" min="1">
                        </div>
                    </div>
                </div>
                <div class="mb-3" id="total-div" style="display:none;">
                    <label for="total" class="form-label text-secondary">Gesamtteiggewicht (g):</label>
                    <input type="number" id="total" class="form-control" value="10000" min="1" readonly>
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary" onclick="calculate()">Berechnen</button>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-12">
            <div class="card shadow p-4 h-100">
                <h4 class="mb-3 text-primary">Ergebnis</h4>
                <div class="result" id="result"></div>
                <hr>
                <div id="rezept-details"></div>
            </div>
        </div>
    <script>
    // Affiche les détails de la recette sélectionnée et met à jour le poids unitaire
    function fetchRezeptDetails() {
        const rezeptId = document.getElementById('rezept_id').value;
        const rezeptName = document.getElementById('rezept_id').options[document.getElementById('rezept_id').selectedIndex].text;
        fetch('get_rezept_details.php?id=' + rezeptId)
            .then(res => res.json())
            .then(data => {
                let html = '<h5 class="mt-3 text-info">Rezept Details</h5>';
                html += '<ul class="list-group list-group-flush">';
                const fields = [
                    ['Knetzeit', 'Knetzeit'],
                    ['Teigtemperatur', 'Teigtemperatur'],
                    ['Teigruhe', 'Teigruhe'],
                    ['Ballengare', 'Ballengare'],
                    ['Backtemperatur', 'Backtemperatur'],
                    ['Schwadengabe', 'Schwadengabe'],
                    ['Backzeit', 'Backzeit'],
                    ['Kerntemperatur', 'Kerntemperatur'],
                    ['Massentemperatur', 'Massentemperatur']
                ];
                let hasDetail = false;
                fields.forEach(([key, label]) => {
                    if (data[key] && data[key] !== '') {
                        html += `<li class=\"list-group-item bg-transparent text-light d-flex justify-content-between\"><span>${label}</span><span>${data[key]}</span></li>`;
                        hasDetail = true;
                    }
                });
                html += '</ul>';
                if (!hasDetail) html = '';
                document.getElementById('rezept-details').innerHTML = html;

                // Afficher les champs spéciaux pour Mischbrot ou Roggenbrot
                const rezeptNameLower = rezeptName.trim().toLowerCase();
                                // Désactiver tous les champs au départ
                                [
                                    'poids_unitaire','quantite',
                                    'poids1','quantite1','poids2','quantite2','poids3','quantite3','poids4','quantite4',
                                    'roggen_poids1','roggen_quantite1','roggen_poids2','roggen_quantite2',
                                    'hefe_poids1','hefe_quantite1','hefe_poids2','hefe_quantite2','hefe_poids3','hefe_quantite3','hefe_poids4','hefe_quantite4','hefe_poids5','hefe_quantite5'
                                ].forEach(id => {
                                    const el = document.getElementById(id);
                                    if (el && id !== 'total') el.disabled = true;
                                });

                                if (rezeptNameLower === 'mischbrot') {
                                        document.getElementById('single-fields').style.display = 'none';
                                        document.getElementById('mischbrot-fields').style.display = 'block';
                                        document.getElementById('roggenbrot-fields').style.display = 'none';
                                        document.getElementById('hefe-quarkteig-fields').style.display = 'none';
                                        // Activer uniquement les champs Mischbrot
                                        ['poids1','quantite1','poids2','quantite2','poids3','quantite3','poids4','quantite4'].forEach(id => {
                                            const el = document.getElementById(id);
                                            if (el) el.disabled = false;
                                        });
                                        // Reset single fields
                                        document.getElementById('poids_unitaire').value = 0;
                                        document.getElementById('quantite').value = 0;
                                } else if (rezeptNameLower === 'roggenbrot') {
                                        document.getElementById('single-fields').style.display = 'none';
                                        document.getElementById('mischbrot-fields').style.display = 'none';
                                        document.getElementById('roggenbrot-fields').style.display = 'block';
                                        document.getElementById('hefe-quarkteig-fields').style.display = 'none';
                                        // Activer uniquement les champs Roggenbrot
                                        ['roggen_poids1','roggen_quantite1','roggen_poids2','roggen_quantite2'].forEach(id => {
                                            const el = document.getElementById(id);
                                            if (el) el.disabled = false;
                                        });
                                        // Reset single fields
                                        document.getElementById('poids_unitaire').value = 0;
                                        document.getElementById('quantite').value = 0;
                                } else if (rezeptNameLower === 'hefe-quarkteig') {
                                        document.getElementById('single-fields').style.display = 'none';
                                        document.getElementById('mischbrot-fields').style.display = 'none';
                                        document.getElementById('roggenbrot-fields').style.display = 'none';
                                        document.getElementById('hefe-quarkteig-fields').style.display = 'block';
                                        // Activer uniquement les champs Hefe-Quarkteig
                                        ['hefe_poids1','hefe_quantite1','hefe_poids2','hefe_quantite2','hefe_poids3','hefe_quantite3','hefe_poids4','hefe_quantite4','hefe_poids5','hefe_quantite5'].forEach(id => {
                                            const el = document.getElementById(id);
                                            if (el) el.disabled = false;
                                        });
                                        // Reset single fields
                                        document.getElementById('poids_unitaire').value = 0;
                                        document.getElementById('quantite').value = 0;
                                } else {
                                        document.getElementById('single-fields').style.display = 'block';
                                        document.getElementById('mischbrot-fields').style.display = 'none';
                                        document.getElementById('roggenbrot-fields').style.display = 'none';
                                        document.getElementById('hefe-quarkteig-fields').style.display = 'none';
                                        // Activer uniquement les champs classiques
                                        ['poids_unitaire','quantite'].forEach(id => {
                                            const el = document.getElementById(id);
                                            if (el) el.disabled = false;
                                        });
                                        // Mettre à jour le champ poids_unitaire si Gewicht existe
                                        if (typeof data['Gewicht'] !== 'undefined' && data['Gewicht'] !== null && data['Gewicht'] !== '') {
                                                document.getElementById('poids_unitaire').value = data['Gewicht'];
                                        }
                                }
                updateTotal();
            });
    }

    // Met à jour les détails à chaque changement de recette
    document.getElementById('rezept_id').addEventListener('change', fetchRezeptDetails);
    window.addEventListener('DOMContentLoaded', fetchRezeptDetails);
   ` </div>
</div>`

function updateTotal() {
    const rezeptName = document.getElementById('rezept_id').options[document.getElementById('rezept_id').selectedIndex].text.trim().toLowerCase();
    const totalDiv = document.getElementById('total-div');
    const totalInput = document.getElementById('total');
    let total = 0;
    if (rezeptName === 'mischbrot') {
        const poids1 = parseFloat(document.getElementById('poids1').value) || 0;
        const quantite1 = parseFloat(document.getElementById('quantite1').value) || 0;
        const poids2 = parseFloat(document.getElementById('poids2').value) || 0;
        const quantite2 = parseFloat(document.getElementById('quantite2').value) || 0;
        const poids3 = parseFloat(document.getElementById('poids3').value) || 0;
        const quantite3 = parseFloat(document.getElementById('quantite3').value) || 0;
        const poids4 = parseFloat(document.getElementById('poids4').value) || 0;
        const quantite4 = parseFloat(document.getElementById('quantite4').value) || 0;
        total = poids1 * quantite1 + poids2 * quantite2 + poids3 * quantite3 + poids4 * quantite4;
        if ((poids1 > 0 && quantite1 > 0) || (poids2 > 0 && quantite2 > 0) || (poids3 > 0 && quantite3 > 0) || (poids4 > 0 && quantite4 > 0)) {
            totalDiv.style.display = "block";
        } else {
            totalDiv.style.display = "none";
        }
    } else if (rezeptName === 'roggenbrot') {
        const poids1 = parseFloat(document.getElementById('roggen_poids1').value) || 0;
        const quantite1 = parseFloat(document.getElementById('roggen_quantite1').value) || 0;
        const poids2 = parseFloat(document.getElementById('roggen_poids2').value) || 0;
        const quantite2 = parseFloat(document.getElementById('roggen_quantite2').value) || 0;
        total = poids1 * quantite1 + poids2 * quantite2;
        if ((poids1 > 0 && quantite1 > 0) || (poids2 > 0 && quantite2 > 0)) {
            totalDiv.style.display = "block";
        } else {
            totalDiv.style.display = "none";
        }
    } else if (rezeptName === 'hefe-quarkteig') {
        let t = 0;
        for (let i = 1; i <= 5; i++) {
            const p = parseFloat(document.getElementById('hefe_poids'+i).value) || 0;
            const q = parseFloat(document.getElementById('hefe_quantite'+i).value) || 0;
            t += p * q;
        }
        total = t;
        if (total > 0) {
            totalDiv.style.display = "block";
        } else {
            totalDiv.style.display = "none";
        }
    } else {
        const poids = parseFloat(document.getElementById('poids_unitaire').value) || 0;
        const quantite = parseFloat(document.getElementById('quantite').value) || 0;
        total = poids * quantite;
        if (poids > 0 && quantite > 0) {
            totalDiv.style.display = "block";
        } else {
            totalDiv.style.display = "none";
        }
    }
    totalInput.value = total > 0 ? total : '';
}

// Met à jour automatiquement le poids total quand on change un champ
document.getElementById('poids_unitaire').addEventListener('input', updateTotal);
document.getElementById('quantite').addEventListener('input', updateTotal);

['poids1','poids2','poids3','poids4','quantite1','quantite2','quantite3','quantite4',
 'roggen_poids1','roggen_poids2','roggen_quantite1','roggen_quantite2',
 'hefe_poids1','hefe_poids2','hefe_poids3','hefe_poids4','hefe_poids5',
 'hefe_quantite1','hefe_quantite2','hefe_quantite3','hefe_quantite4','hefe_quantite5']
    .forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', updateTotal);
    });

// Empêche la saisie de valeurs négatives ou de lettres
function cleanFloatInput(input) {
    let val = input.value.replace(/[^0-9.]/g, '');
    const parts = val.split('.');
    if (parts.length > 2) val = parts[0] + '.' + parts.slice(1).join('');
    if (val.startsWith('.')) val = '0' + val;
    input.value = val;
    if (parseFloat(input.value) < 0) input.value = '';
}
function cleanIntInput(input) {
    input.value = input.value.replace(/[^0-9]/g, '');
    if (input.value < 1) input.value = '';
}
document.getElementById('poids_unitaire').addEventListener('input', function(e) {
    cleanFloatInput(this);
    updateTotal();
});
document.getElementById('quantite').addEventListener('input', function(e) {
    cleanIntInput(this);
    updateTotal();
});
['poids1','poids2','poids3','poids4'].forEach(id => {
    document.getElementById(id).addEventListener('input', function() {
        cleanFloatInput(this);
        updateTotal();
    });
});
['quantite1','quantite2','quantite3','quantite4'].forEach(id => {
    document.getElementById(id).addEventListener('input', function() {
        cleanIntInput(this);
        updateTotal();
    });
});

function calculate() {
    let formData = new FormData();
    formData.append("rezept_id", document.getElementById("rezept_id").value);
    const rezeptName = document.getElementById('rezept_id').options[document.getElementById('rezept_id').selectedIndex].text.trim().toLowerCase();
    formData.append("total", document.getElementById("total").value);
    if (rezeptName === 'mischbrot') {
        formData.append("poids1", document.getElementById("poids1").value);
        formData.append("quantite1", document.getElementById("quantite1").value);
        formData.append("poids2", document.getElementById("poids2").value);
        formData.append("quantite2", document.getElementById("quantite2").value);
        formData.append("poids3", document.getElementById("poids3").value);
        formData.append("quantite3", document.getElementById("quantite3").value);
        formData.append("poids4", document.getElementById("poids4").value);
        formData.append("quantite4", document.getElementById("quantite4").value);
    } else if (rezeptName === 'roggenbrot') {
        formData.append("roggen_poids1", document.getElementById("roggen_poids1").value);
        formData.append("roggen_quantite1", document.getElementById("roggen_quantite1").value);
        formData.append("roggen_poids2", document.getElementById("roggen_poids2").value);
        formData.append("roggen_quantite2", document.getElementById("roggen_quantite2").value);
    } else if (rezeptName === 'hefe-quarkteig') {
        for (let i = 1; i <= 5; i++) {
            formData.append("hefe_poids"+i, document.getElementById("hefe_poids"+i).value);
            formData.append("hefe_quantite"+i, document.getElementById("hefe_quantite"+i).value);
        }
    } else {
        formData.append("poids_unitaire", document.getElementById("poids_unitaire").value);
        formData.append("quantite", document.getElementById("quantite").value);
    }

    fetch("calculate.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        let html = '';
        // Affichage des ingrédients principaux
        if (data.zutaten_principaux && data.zutaten_principaux.length > 0) {
            html += `<h5 class='text-success mt-3'>Hauptzutaten</h5>`;
            data.zutaten_principaux.forEach(z => {
                const kg = (z.menge / 1000).toFixed(1);
                html += `
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="text-light">${z.name}</span>
            <span>
                <span class="badge bg-danger">${z.menge} g</span>
                <span class="badge bg-info ms-2">${kg} kg</span>
            </span>
        </div>`;
            });
        }
        // Affichage des Quellestuecke
        if (data.quellestuecke && data.quellestuecke.length > 0) {
            html += `<h5 class='text-warning mt-4'>Quellestücke</h5>`;
            data.quellestuecke.forEach(z => {
                const kg = (z.menge / 1000).toFixed(1);
                html += `
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="text-light">${z.name}</span>
            <span>
                <span class="badge bg-danger">${z.menge} g</span>
                <span class="badge bg-info ms-2">${kg} kg</span>
            </span>
        </div>`;
            });
        }
        if (!html) {
            html = "<span class='text-warning'>Aucun résultat.</span>";
        }
        document.getElementById("result").innerHTML = html;
        // Affiche les boutons d'export après calcul
        document.getElementById('export-btns').style.display = 'block';
    })
    .catch(() => {
        document.getElementById("result").innerHTML = "<span class='text-danger'>Fehler beim Berechnen.</span>";
        document.getElementById('export-btns').style.display = 'none';
    });
}

// Initialiser le poids total au chargement
updateTotal();
</script>

<?php include "footer.php"; ?>
<script>
// Export PDF/Excel : n'exporte que la recette sélectionnée, poids, quantité, et résultat calculé
function getExportData() {
    const rezeptName = document.getElementById('rezept_id').options[document.getElementById('rezept_id').selectedIndex].text;
    let poids = '';
    let quantite = '';
    let total = document.getElementById('total').value;
    let resultHtml = document.getElementById('result').innerHTML;
    // Détection du mode
    if (document.getElementById('single-fields').style.display !== 'none') {
        poids = document.getElementById('poids_unitaire').value;
        quantite = document.getElementById('quantite').value;
    } else if (document.getElementById('mischbrot-fields').style.display !== 'none') {
        poids = [1,2,3,4].map(i => document.getElementById('poids'+i).value).join(' / ');
        quantite = [1,2,3,4].map(i => document.getElementById('quantite'+i).value).join(' / ');
    } else if (document.getElementById('roggenbrot-fields').style.display !== 'none') {
        poids = [1,2].map(i => document.getElementById('roggen_poids'+i).value).join(' / ');
        quantite = [1,2].map(i => document.getElementById('roggen_quantite'+i).value).join(' / ');
    } else if (document.getElementById('hefe-quarkteig-fields').style.display !== 'none') {
        poids = [1,2,3,4,5].map(i => document.getElementById('hefe_poids'+i).value).join(' / ');
        quantite = [1,2,3,4,5].map(i => document.getElementById('hefe_quantite'+i).value).join(' / ');
    }
    return {
        rezeptName,
        poids,
        quantite,
        total,
        resultHtml
    };
}

document.getElementById('export-pdf').addEventListener('click', function() {
    const doc = new jspdf.jsPDF();
    const data = getExportData();
    let y = 10;
    doc.setFontSize(16);
    doc.text('Rezept: ' + data.rezeptName, 10, y); y += 10;
    doc.setFontSize(12);
    doc.text('Poids: ' + data.poids, 10, y); y += 8;
    doc.text('Quantité: ' + data.quantite, 10, y); y += 8;
    doc.text('Poids total: ' + data.total + ' g', 10, y); y += 10;
    // Convertit le HTML du résultat en texte simple
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = data.resultHtml;
    const text = tempDiv.innerText;
    doc.text('Ergebnis:', 10, y); y += 8;
    doc.setFontSize(11);
    doc.text(text, 10, y);
    doc.save('recette.pdf');
});

document.getElementById('export-excel').addEventListener('click', function() {
    const data = getExportData();
    const ws_data = [
        ['Rezept', data.rezeptName],
        ['Poids', data.poids],
        ['Quantité', data.quantite],
        ['Poids total (g)', data.total],
        [],
        ['Ergebnis:'],
    ];
    // Convertit le HTML du résultat en texte simple, puis en lignes
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = data.resultHtml;
    tempDiv.innerText.split('\n').forEach(row => ws_data.push([row]));
    const ws = XLSX.utils.aoa_to_sheet(ws_data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Recette');
    XLSX.writeFile(wb, 'recette.xlsx');
});
</script>
</body>
</html>