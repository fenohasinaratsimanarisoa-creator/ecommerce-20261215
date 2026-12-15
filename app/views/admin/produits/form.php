<?php
$valeur = function (string $cle, $defaut = '') use ($produit) {
    return $produit[$cle] ?? $defaut;
};
?>
<h1 class="h3 mb-3"><?= $produit ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>

<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars((string)$valeur('nom')) ?>">
    </div>
    <div class="form-group">
        <label for="prix">Prix</label>
        <input type="text" class="form-control" id="prix" name="prix" value="<?= htmlspecialchars((string)$valeur('prix')) ?>">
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
        <select class="form-control" id="categorie_id" name="categorie_id">
            <option value="0">-- Choisir --</option>
            <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (int)$valeur('categorie_id', 0) === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if ($produit && $produit['photo']): ?>
    <div class="form-group">
        <label>Photo actuelle</label><br>
        <img src="<?= htmlspecialchars(url_photo($produit['photo'])) ?>" alt="" style="height:90px">
    </div>
    <?php endif; ?>
    <div class="form-group">
        <label for="photo"><?= $produit ? 'Remplacer la photo (facultatif)' : 'Photo' ?></label>
        <input type="file" class="form-control-file" id="photo" name="photo" accept="image/*">
    </div>
    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="/admin/produits" class="btn btn-secondary">Annuler</a>
</form>
