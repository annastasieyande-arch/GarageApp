<?php require __DIR__ . '/partials/header.php'; ?>

<h2>Atelier - Véhicules en attente de réparation</h2>

<?php if (isset($message)): ?>
    <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if (empty($vehicules)): ?>
    <div class="alert alert-info">Aucun véhicule en attente de réparation.</div>
<?php else: ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Plaque</th>
                    <th>Client</th>
                    <th>Heures</th>
                    <th>Intervention</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehicules as $v): ?>
                    <tr>
                        <td><?= htmlspecialchars($v['id']) ?></td>
                        <td><?= htmlspecialchars($v['plaque_immatriculation']) ?></td>
                        <td><?= htmlspecialchars($v['nom_client']) ?></td>
                        <td><?= htmlspecialchars($v['heures_travail']) ?> h</td>
                        <td><?= htmlspecialchars($v['type_intervention']) ?></td>
                        <td><span class="badge badge-warning"><?= htmlspecialchars($v['statut']) ?></span></td>
                        <td>
                            <form method="POST" action="index.php?action=cloturer" class="inline-form">
                                <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm">Terminé</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
