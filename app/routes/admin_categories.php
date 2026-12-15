<?php
function liste_categories_admin(string $erreur = ''): void
{
    page_admin('admin/categories/liste', [
        'categories' => categories_avec_compte(),
        'erreur' => $erreur,
    ], 'Catégories');
}

function formulaire_categorie(?array $categorie, string $erreur, string $nom, string $titre): void
{
    page_admin('admin/categories/form', [
        'categorie' => $categorie,
        'erreur' => $erreur,
        'nom' => $nom,
    ], $titre);
}

Flight::route('GET /admin/categories', function () {
    liste_categories_admin();
});

Flight::route('GET /admin/categories/ajout', function () {
    formulaire_categorie(null, '', '', 'Ajouter une catégorie');
});

Flight::route('POST /admin/categories/ajout', function () {
    $nom = trim((string)($_POST['nom'] ?? ''));
    if ($nom === '') {
        formulaire_categorie(null, 'Le nom est obligatoire.', $nom, 'Ajouter une catégorie');
        return;
    }
    ajouter_categorie($nom);
    Flight::redirect('/admin/categories');
});

Flight::route('GET /admin/categories/@id:[0-9]+/modifier', function ($id) {
    $categorie = trouver_categorie((int)$id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    formulaire_categorie($categorie, '', $categorie['nom'], 'Modifier une catégorie');
});

Flight::route('POST /admin/categories/@id:[0-9]+/modifier', function ($id) {
    $categorie = trouver_categorie((int)$id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    $nom = trim((string)($_POST['nom'] ?? ''));
    if ($nom === '') {
        formulaire_categorie($categorie, 'Le nom est obligatoire.', $nom, 'Modifier une catégorie');
        return;
    }
    modifier_categorie((int)$id, $nom);
    Flight::redirect('/admin/categories');
});

Flight::route('POST /admin/categories/@id:[0-9]+/supprimer', function ($id) {
    $categorie = trouver_categorie((int)$id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    $nb = nombre_produits_categorie((int)$id);
    if ($nb > 0) {
        liste_categories_admin('Impossible de supprimer « ' . $categorie['nom'] . ' » : elle contient ' . $nb . ' produit(s).');
        return;
    }
    supprimer_categorie((int)$id);
    Flight::redirect('/admin/categories');
});
