<?php
$valeur = function (string $cle, $defaut = '') use ($ancien, $produit) {
    return $ancien[$cle] ?? ($produit[$cle] ?? $defaut);
};
$cochees = array_map('intval', (array)($_POST['supprimer_photos'] ?? []));
?>
<h1 class="h3 mb-3"><?= $produit ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>

<?php if ($erreurs): ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php foreach ($erreurs as $message): ?>
        <li><?= htmlspecialchars($message) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>" id="nom" name="nom" value="<?= htmlspecialchars((string)$valeur('nom')) ?>">
    </div>
    <div class="form-group">
        <label for="prix">Prix</label>
        <input type="text" class="form-control <?= isset($erreurs['prix']) ? 'is-invalid' : '' ?>" id="prix" name="prix" value="<?= htmlspecialchars((string)$valeur('prix')) ?>">
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars((string)$valeur('description')) ?></textarea>
    </div>
    <div class="form-group">
        <label for="note">Note</label>
        <select class="form-control" id="note" name="note">
            <?php for ($n = 1; $n <= 5; $n++): ?>
            <option value="<?= $n ?>" <?= (int)$valeur('note', 5) === $n ? 'selected' : '' ?>><?= $n ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="categorie_id">Catégorie</label>
        <select class="form-control <?= isset($erreurs['categorie_id']) ? 'is-invalid' : '' ?>" id="categorie_id" name="categorie_id">
            <option value="0">-- Choisir --</option>
            <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (int)$valeur('categorie_id', 0) === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php if ($photos): ?>
    <div class="form-group">
        <label>Photos actuelles (cochez pour supprimer)</label>
        <div class="d-flex flex-wrap">
            <?php foreach ($photos as $ph): ?>
            <label class="mr-3 text-center">
                <img src="<?= htmlspecialchars(url_photo($ph['fichier'])) ?>" alt="" style="height:90px"><br>
                <input type="checkbox" name="supprimer_photos[]" value="<?= (int)$ph['id'] ?>" <?= in_array((int)$ph['id'], $cochees, true) ? 'checked' : '' ?>> Supprimer
            </label>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="form-group">
        <label for="photos"><?= $produit ? 'Ajouter des photos' : 'Photos (2 minimum)' ?></label>
        <input type="file" class="form-control-file" id="photos" name="photos[]" multiple accept="image/*">
        <?php if ($erreurs): ?>
        <small class="form-text text-muted">Les fichiers ne sont pas conservés après une erreur : choisissez-les à nouveau.</small>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="/admin/produits" class="btn btn-secondary">Annuler</a>
</form>
