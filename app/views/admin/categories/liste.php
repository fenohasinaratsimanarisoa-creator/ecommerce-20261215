<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Catégories</h1>
    <a class="btn btn-primary" href="/admin/categories/ajout">Ajouter une catégorie</a>
</div>
<?php if ($erreur): ?>
<div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>
<table class="table table-striped table-bordered">
    <thead class="thead-dark">
        <tr><th>ID</th><th>Nom</th><th>Produits</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= (int)$c['id'] ?></td>
            <td><?= htmlspecialchars($c['nom']) ?></td>
            <td><?= (int)$c['nb_produits'] ?></td>
            <td>
                <a class="btn btn-sm btn-warning" href="/admin/categories/<?= (int)$c['id'] ?>/modifier">Modifier</a>
                <form method="post" action="/admin/categories/<?= (int)$c['id'] ?>/supprimer" style="display:inline" onsubmit="return confirm('Supprimer cette catégorie ?')">
                    <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$categories): ?>
        <tr><td colspan="4" class="text-center">Aucune catégorie.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
