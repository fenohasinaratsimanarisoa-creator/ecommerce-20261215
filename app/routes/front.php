<?php
Flight::route('/', function () {
    $sections = [];
    foreach (liste_categories() as $categorie) {
        $categorie['produits'] = array_slice(produits_par_categorie((int)$categorie['id']), 0, 8);
        if ($categorie['produits']) {
            $sections[] = $categorie;
        }
    }
    $lienProduits = $sections ? '/categorie/' . (int)$sections[0]['id'] : '/';
    page('home', ['sections' => $sections, 'lienProduits' => $lienProduits], 'Accueil');
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = trouver_categorie((int)$id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    page('produits', [
        'categorie' => $categorie,
        'produits' => produits_par_categorie((int)$id),
    ], $categorie['nom']);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit((int)$id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    page('fiche', [
        'produit' => $produit,
        'photos' => photos_du_produit((int)$id),
    ], $produit['nom']);
});
