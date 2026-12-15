<h1 class="h3 mb-3"><?= $categorie ? 'Modifier la catégorie' : 'Ajouter une catégorie' ?></h1>
<?php if ($erreur): ?>
<div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>
<form method="post">
    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" class="form-control <?= $erreur ? 'is-invalid' : '' ?>" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>">
    </div>
    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="/admin/categories" class="btn btn-secondary">Annuler</a>
</form>
