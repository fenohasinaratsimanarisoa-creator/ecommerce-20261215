<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Produits</h1>
    <a class="btn btn-primary" href="/admin/produits/ajout">Ajouter un produit</a>
</div>
<table class="table table-striped table-bordered">
    <thead class="thead-dark">
        <tr><th>ID</th><th>Photo</th><th>Nom</th><th>Prix</th><th>Catégorie</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= (int)$p['id'] ?></td>
            <td><img src="<?= htmlspecialchars(url_photo($p['photo'])) ?>" alt="" style="height:50px"></td>
            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td>$<?= number_format((float)$p['prix'], 2) ?></td>
            <td><?= htmlspecialchars((string)$p['categorie_nom']) ?></td>
            <td>
                <a class="btn btn-sm btn-outline-secondary" href="/produit/<?= (int)$p['id'] ?>">Voir</a>
                <a class="btn btn-sm btn-warning" href="/admin/produits/<?= (int)$p['id'] ?>/modifier">Modifier</a>
                <form method="post" action="/admin/produits/<?= (int)$p['id'] ?>/supprimer" style="display:inline" onsubmit="return confirm('Supprimer ce produit ?')">
                    <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$produits): ?>
        <tr><td colspan="6" class="text-center">Aucun produit.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
