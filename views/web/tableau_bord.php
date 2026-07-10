<?php require __DIR__ . '/partials/header.php'; ?>

<h2>Tableau de bord du garage</h2>

<div class="grid-2">
    <div class="card card-success card-text-white">
        <div class="card-body">
            <h5 class="card-title">Chiffre d'affaires généré</h5>
            <p class="card-value"><?= number_format($ca['total'], 0, ',', ' ') ?> FCFA</p>
            <p><?= $ca['nombre_reparations'] ?> réparation(s) terminée(s)</p>
        </div>
    </div>
    <div class="card card-primary card-text-white">
        <div class="card-body">
            <h5 class="card-title">Intervention la plus fréquente</h5>
            <?php if ($interventionFrequente): ?>
                <p class="card-value"><?= htmlspecialchars($interventionFrequente['type_intervention']) ?></p>
                <p>(<?= (int)$interventionFrequente['total'] ?> occurrence(s) au total)</p>
            <?php else: ?>
                <p>Aucune donnée disponible.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<h4>Détail des réparations facturées</h4>
<?php if (empty($ca['details'])): ?>
    <div class="alert alert-info">Aucune réparation terminée pour le moment.</div>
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
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ca['details'] as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['id']) ?></td>
                        <td><?= htmlspecialchars($d['plaque_immatriculation']) ?></td>
                        <td><?= htmlspecialchars($d['nom_client']) ?></td>
                        <td><?= htmlspecialchars($d['heures_travail']) ?> h</td>
                        <td><?= htmlspecialchars($d['type_intervention']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
