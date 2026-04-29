
<?php require "db.php"; ?>
<?php include "header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow p-4">
            <h2 class="mb-4 text-primary">Alle Rezepte</h2>
            <a href="rezept_erstellen.php" class="btn btn-success mb-3">+ Neues Rezept</a>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Erstellt am</th>
                        <th>Aktion</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM rezepte ORDER BY name ASC");
                while($r = $stmt->fetch()) {
                    echo "<tr>
                        <td>".htmlspecialchars($r['name'])."</td>
                        <td>".$r['erstellt_am']."</td>
                        <td>
                            <a href='rezept_erstellen.php?id={$r['id']}' class='btn btn-sm btn-primary'>Bearbeiten</a>
                        </td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>