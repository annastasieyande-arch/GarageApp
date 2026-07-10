<?php require __DIR__ . '/partials/header.php'; ?>

<h2>Accueil - Dépôt d'un véhicule</h2>

<?php if (isset($message)): ?>
    <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="card card-form">
    <div class="card-body">
        <form method="POST" action="index.php?action=enregistrer">
            <div class="form-group">
                <label class="form-label">Plaque d'immatriculation</label>
                <input type="text" name="plaque" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Nom du client</label>
                <input type="text" name="client" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Heures de travail estimées</label>
                <input type="number" name="heures" min="1" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Type d'intervention</label>
                <select name="type" class="form-select" required>
                    <option value="">-- Choisir --</option>
                    <option value="DIAGNOSTIC">Diagnostic</option>
                    <option value="MECANIQUE">Mécanique</option>
                    <option value="CARROSSERIE">Carrosserie</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer le véhicule</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
