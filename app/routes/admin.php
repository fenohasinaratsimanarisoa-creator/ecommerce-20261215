<?php
function donnees_formulaire_produit(): array
{
    return [
        'nom' => trim((string)($_POST['nom'] ?? '')),
        'prix' => trim((string)($_POST['prix'] ?? '')),
        'description' => trim((string)($_POST['description'] ?? '')),
        'note' => (int)($_POST['note'] ?? 0),
        'categorie_id' => (int)($_POST['categorie_id'] ?? 0),
    ];
}

function formulaire_produit(?array $produit, string $titre): void
{
    page_admin('admin/produits/form', [
        'produit' => $produit,
        'categories' => liste_categories(),
    ], $titre);
}

Flight::route('GET /admin', function () {
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits', function () {
    page_admin('admin/produits/liste', ['produits' => tous_les_produits()], 'Produits');
});

Flight::route('GET /admin/produits/ajout', function () {
    formulaire_produit(null, 'Ajouter un produit');
});

Flight::route('POST /admin/produits/ajout', function () {
    $donnees = donnees_formulaire_produit();
    $donnees['photo'] = enregistrer_upload_simple();
    ajouter_produit($donnees);
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $produit = fiche_produit((int)$id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    formulaire_produit($produit, 'Modifier un produit');
});

Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $id = (int)$id;
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $donnees = donnees_formulaire_produit();
    $donnees['photo'] = enregistrer_upload_simple() ?? $produit['photo'];
    modifier_produit($id, $donnees);
    Flight::redirect('/admin/produits');
});
