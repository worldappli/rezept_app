
<?php require "db.php"; ?>
<?php include "header.php"; ?>

<?php
// Charger toutes les zutaten pour la liste déroulante
$zutaten_options = [];
$zutaten_stmt = $pdo->query("SELECT id, name FROM zutaten ORDER BY name ASC");
while ($z = $zutaten_stmt->fetch()) {
    $zutaten_options[] = $z;
}

// Si édition, charger la recette
$edit = false;
if (isset($_GET['id'])) {
    $edit = true;
    $stmt = $pdo->prepare("SELECT * FROM rezepte WHERE id=?");
    $stmt->execute([$_GET['id']]);
    $rezept = $stmt->fetch();
    $zutaten_rezept_stmt = $pdo->prepare("SELECT rz.*, z.name, z.id as zutat_id FROM rezept_zutaten rz JOIN zutaten z ON rz.zutat_id=z.id WHERE rz.rezept_id=?");
    $zutaten_rezept_stmt->execute([$_GET['id']]);
    $zutaten = $zutaten_rezept_stmt->fetchAll();
    // Charger les Quellestuecke
    $quellestuecke = [];
    $quellestuecke_stmt = $pdo->prepare("SELECT q.*, z.name, z.id as zutat_id FROM quellestuecke q JOIN zutaten z ON q.zutat_id=z.id WHERE q.rezept_id=?");
    $quellestuecke_stmt->execute([$_GET['id']]);
    $quellestuecke = $quellestuecke_stmt->fetchAll();
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow p-4">
            <h2 class="mb-4 text-primary"><?= $edit ? "Rezept bearbeiten" : "Neues Rezept erstellen" ?></h2>
            <form method="post" action="rezept_speichern.php" id="rezeptForm">
                <input type="hidden" name="id" value="<?= $edit ? $rezept['id'] : '' ?>">
                <div class="mb-3">
                    <label class="form-label text-secondary">Rezeptname</label>
                    <input type="text" class="form-control" name="name" required value="<?= $edit ? htmlspecialchars($rezept['name']) : '' ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-secondary">Zutaten & Prozent (%)</label>
                    <div id="zutaten-list">
                        <datalist id="zutaten-list-datalist">
                            <?php foreach ($zutaten_options as $opt): ?>
                                <option value="<?= htmlspecialchars($opt['name']) ?>" data-id="<?= $opt['id'] ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                        <?php if ($edit && $zutaten): foreach ($zutaten as $z): ?>
                        <div class="input-group mb-2">
                            <input list="zutaten-list-datalist" class="form-control zutaten-input" name="zutaten[]" autocomplete="off" value="<?= htmlspecialchars($z['name']) ?>" data-zutaten-id="<?= $z['zutat_id'] ?>">
                            <input type="number" class="form-control" name="prozent[]" value="<?= $z['prozent'] ?>" placeholder="%" min="0" max="100" step="any" required>
                            <button type="button" class="btn btn-outline-danger btn-sm ms-2" onclick="removeZutat(this)">Entfernen</button>
                            <button type="button" class="btn btn-outline-success btn-sm ms-2" onclick="openZutatModal(this)">Neue Zutat</button>
                        </div>
                        <?php endforeach; else: ?>
                        <div class="input-group mb-2">
                            <input list="zutaten-list-datalist" class="form-control zutaten-input" name="zutaten[]" autocomplete="off">
                            <input type="number" class="form-control" name="prozent[]" placeholder="%" min="0" max="100" step="any" required>
                            <button type="button" class="btn btn-outline-danger btn-sm ms-2" onclick="removeZutat(this)">Entfernen</button>
                            <button type="button" class="btn btn-outline-success btn-sm ms-2" onclick="openZutatModal(this)">Neue Zutat</button>
                        </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addZutat()">+ Zutat</button>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary">Quellestuecke (optionnel)</label>
                    <div id="quellestuecke-list">
        <datalist id="zutaten-list-datalist">
            <?php foreach ($zutaten_options as $opt): ?>
                <option value="<?= htmlspecialchars($opt['name']) ?>" data-id="<?= $opt['id'] ?>"></option>
            <?php endforeach; ?>
        </datalist>
                        <?php if ($edit && !empty($quellestuecke)): foreach ($quellestuecke as $q): ?>
                        <div class="input-group mb-2">
            <input list="zutaten-list-datalist" class="form-control zutaten-input" name="quellestuecke_nom[]" autocomplete="off" value="<?= htmlspecialchars($q['name']) ?>" data-zutaten-id="<?= $q['zutat_id'] ?>">
                            <input type="number" class="form-control" name="quellestuecke_prozent[]" value="<?= $q['prozent'] ?>" placeholder="%" min="0" max="100" step="any" required>
                            <button type="button" class="btn btn-outline-danger btn-sm ms-2" onclick="this.parentNode.remove()">Entfernen</button>
                            <button type="button" class="btn btn-outline-success btn-sm ms-2" onclick="openZutatModal(this)">Neue Zutat</button>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addQuellestueck()">+ Quellestück</button>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary">Gewicht (g)</label>
                    <input type="number" class="form-control" name="Gewicht" min="0" step="any" value="<?= $edit ? htmlspecialchars($rezept['Gewicht'] ?? '') : '' ?>">
                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Knetzeit</label>
                                        <input type="text" class="form-control" name="Knetzeit" value="<?= $edit ? htmlspecialchars($rezept['Knetzeit'] ?? '') : '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Teigtemperatur</label>
                                        <input type="text" class="form-control" name="Teigtemperatur" value="<?= $edit ? htmlspecialchars($rezept['Teigtemperatur'] ?? '') : '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Teigruhe</label>
                                        <input type="text" class="form-control" name="Teigruhe" value="<?= $edit ? htmlspecialchars($rezept['Teigruhe'] ?? '') : '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Ballengare</label>
                                        <input type="text" class="form-control" name="Ballengare" value="<?= $edit ? htmlspecialchars($rezept['Ballengare'] ?? '') : '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Backtemperatur</label>
                                        <input type="text" class="form-control" name="Backtemperatur" value="<?= $edit ? htmlspecialchars($rezept['Backtemperatur'] ?? '') : '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Schwadengabe</label>
                                        <input type="text" class="form-control" name="Schwadengabe" value="<?= $edit ? htmlspecialchars($rezept['Schwadengabe'] ?? '') : '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Backzeit</label>
                                        <input type="text" class="form-control" name="Backzeit" value="<?= $edit ? htmlspecialchars($rezept['Backzeit'] ?? '') : '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Kerntemperatur</label>
                                        <input type="text" class="form-control" name="Kerntemperatur" value="<?= $edit ? htmlspecialchars($rezept['Kerntemperatur'] ?? '') : '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-secondary">Massentemperatur</label>
                                        <input type="text" class="form-control" name="Massentemperatur" value="<?= $edit ? htmlspecialchars($rezept['Massentemperatur'] ?? '') : '' ?>">
                                    </div>
                                </div>
                </div>
                                <div class="d-flex justify-content-end mt-4">
                                    <button class="btn btn-primary " type="submit">Speichern</button>
                                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Nouvelle Zutat -->
<div class="modal fade" id="zutatModal" tabindex="-1" aria-labelledby="zutatModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-light">
            <div class="modal-header">
                <h5 class="modal-title" id="zutatModalLabel">Neue Zutat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="zutatNameInput" class="form-label">Zutatname</label>
                <input type="text" class="form-control mb-2" id="zutatNameInput" placeholder="z.B. Salz">
                <label for="zutatEinheitInput" class="form-label">Einheit</label>
                <select class="form-select mb-2" id="zutatEinheitInput">
                    <option value="g">g (Gramm)</option>
                    <option value="kg">kg (Kilogramm)</option>
                    <option value="ml">ml (Milliliter)</option>
                    <option value="l">l (Liter)</option>
                    <option value="Stück">Stück</option>
                </select>
                <div id="zutatModalAlert" class="alert alert-danger mt-2 d-none" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                <button type="button" class="btn btn-primary" onclick="createZutat()">Erstellen</button>
            </div>
        </div>
    </div>
</div>

<!-- Shadow/Toast pour succès -->
<div id="zutatToast" class="toast align-items-center text-bg-success border-0 position-fixed bottom-0 end-0 m-4" role="alert" aria-live="assertive" aria-atomic="true" style="z-index:9999;">
    <div class="d-flex">
        <div class="toast-body">
            Neue Zutat hinzugefügt!
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
</div>


<script>
let lastZutatSelect = null;
function openZutatModal(btn) {
    lastZutatSelect = btn.closest('.input-group').querySelector('select');
    document.getElementById('zutatNameInput').value = '';
    document.getElementById('zutatModalAlert').classList.add('d-none');
    let modal = new bootstrap.Modal(document.getElementById('zutatModal'));
    modal.show();
}

function createZutat() {
    const name = document.getElementById('zutatNameInput').value.trim();
    const alertBox = document.getElementById('zutatModalAlert');
    const einheit = document.getElementById('zutatEinheitInput').value;
    if (!name) {
        alertBox.textContent = 'Name eingeben.';
        alertBox.classList.remove('d-none');
        return;
    }
    fetch('https://worldappli.com/rezept_app/zutat_create.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'name=' + encodeURIComponent(name) + '&einheit=' + encodeURIComponent(einheit)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll('select[name="zutaten[]"]').forEach(sel => {
                let exists = Array.from(sel.options).some(opt => opt.value == data.id);
                if (!exists) {
                    let opt = document.createElement('option');
                    opt.value = data.id;
                    opt.textContent = data.name;
                    sel.appendChild(opt);
                }
            });
            if (lastZutatSelect) {
                lastZutatSelect.value = data.id;
            }
            bootstrap.Modal.getInstance(document.getElementById('zutatModal')).hide();
            let toast = new bootstrap.Toast(document.getElementById('zutatToast'));
            toast.show();
        } else {
            alertBox.textContent = data.message || 'Erreur.';
            alertBox.classList.remove('d-none');
        }
    })
    .catch(() => {
        alertBox.textContent = 'Erreur réseau.';
        alertBox.classList.remove('d-none');
    });
}

//function addZutat() {
  //  let options = `<?php foreach ($zutaten_options as $opt): ?><option value=\"<?= $opt['id'] ?>\"><?= htmlspecialchars($opt['name']) ?></option><?php endforeach; ?>`;
    //let html = `<div class=\"input-group mb-2\">\n    <select class=\"form-select\" name=\"zutaten[]\">\n        <option value=\"\">Zutat wählen...</option>\n        ${options}\n    </select>\n    <input type=\"number\" class=\"form-control\" name=\"prozent[]\" placeholder=\"%\" min=\"0\" max=\"100\" step=\"any\" required>\n    <button type=\"button\" class=\"btn btn-outline-danger btn-sm ms-2\" onclick=\"removeZutat(this)\">Entfernen</button>\n    <button type=\"button\" class=\"btn btn-outline-success btn-sm ms-2\" onclick=\"openZutatModal(this)\">Neue Zutat</button>\n</div>`;
    //document.getElementById('zutaten-list').insertAdjacentHTML('beforeend', html.replace(/\\"/g, '"').replace(/\\n/g, '\n'));
//}

function addZutat() {
    let container = document.getElementById('zutaten-list');
    let div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input list="zutaten-list-datalist" class="form-control zutaten-input" name="zutaten[]" autocomplete="off">
        <input type="number" class="form-control" name="prozent[]" placeholder="%" min="0" max="100" step="any" required>
        <button type="button" class="btn btn-outline-danger btn-sm ms-2" onclick="removeZutat(this)">Entfernen</button>
        <button type="button" class="btn btn-outline-success btn-sm ms-2" onclick="openZutatModal(this)">Neue Zutat</button>
    `;
    container.appendChild(div);
}

function removeZutat(btn) {
    btn.closest('.input-group').remove();
}

// Validation avant soumission : chaque ligne doit avoir une zutat sélectionnée et un pourcentage rempli
document.getElementById('rezeptForm').addEventListener('submit', function(e) {
    let ok = true;
    let selects = document.querySelectorAll('select[name="zutaten[]"]');
    let inputs = document.querySelectorAll('input[name="prozent[]"]');
    selects.forEach((sel, idx) => {
        if (!sel.value || sel.value === "") {
            ok = false;
            sel.classList.add('is-invalid');
        } else {
            sel.classList.remove('is-invalid');
        }
        if (!inputs[idx].value || isNaN(inputs[idx].value)) {
            ok = false;
            inputs[idx].classList.add('is-invalid');
        } else {
            inputs[idx].classList.remove('is-invalid');
        }
    });
    if (!ok) {
        e.preventDefault();
        alert('Merci de remplir chaque ingrédient et son pourcentage.');
    }
});

let lastZutatInput = null;
function openZutatModal(btn) {
    lastZutatInput = btn.closest('.input-group').querySelector('.zutaten-input');
    document.getElementById('zutatNameInput').value = '';
    document.getElementById('zutatModalAlert').classList.add('d-none');
    let modal = new bootstrap.Modal(document.getElementById('zutatModal'));
    modal.show();
}

function addQuellestueck() {
    const container = document.getElementById('quellestuecke-list');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input list="zutaten-list-datalist" class="form-control zutaten-input" name="quellestuecke_nom[]" autocomplete="off">
        <input type="number" class="form-control" name="quellestuecke_prozent[]" placeholder="%" min="0" max="100" step="any" required>
        <button type="button" class="btn btn-outline-danger btn-sm ms-2" onclick="this.parentNode.remove()">Entfernen</button>
        <button type="button" class="btn btn-outline-success btn-sm ms-2" onclick="openZutatModal(this)">Neue Zutat</button>
    `;
    container.appendChild(div);
}
</script>

<?php include "footer.php"; ?>