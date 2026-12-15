<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre ?? 'Admin') ?></title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="/admin/produits">Admin</a>
    <a class="nav-link text-white" href="/admin/produits">Produits</a>
    <a class="nav-link text-white" href="/admin/categories">Catégories</a>
    <a class="nav-link text-white ml-auto" href="/">Voir le site</a>
</nav>
<div class="container mt-4 mb-5">
    <?= $contenu ?>
</div>
<script src="/assets/js/jquery-2.1.0.min.js"></script>
<script src="/assets/js/popper.js"></script>
<script src="/assets/js/bootstrap.min.js"></script>
</body>
</html>
