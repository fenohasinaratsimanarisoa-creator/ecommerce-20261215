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

function formulaire_produit(?array $produit, array $erreurs, array $ancien, string $titre): void
{
    page_admin('admin/produits/form', [
        'produit' => $produit,
        'categories' => liste_categories(),
        'photos' => $produit ? photos_du_produit((int)$produit['id']) : [],
        'erreurs' => $erreurs,
        'ancien' => $ancien,
    ], $titre);
}

Flight::route('GET /admin', function () {
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits', function () {
    page_admin('admin/produits/liste', ['produits' => tous_les_produits()], 'Produits');
});

Flight::route('GET /admin/produits/ajout', function () {
    formulaire_produit(null, [], [], 'Ajouter un produit');
});

Flight::route('POST /admin/produits/ajout', function () {
    $donnees = donnees_formulaire_produit();
    $fichiers = fichiers_envoyes();
    $erreurs = valider_produit($donnees, count($fichiers));
    if ($erreurs) {
        formulaire_produit(null, $erreurs, $donnees, 'Ajouter un produit');
        return;
    }
    $noms = array_map('enregistrer_upload', $fichiers);
    $donnees['photo'] = $noms[0];
    $id = ajouter_produit($donnees);
    enregistrer_photos($id, $noms);
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $produit = fiche_produit((int)$id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    formulaire_produit($produit, [], [], 'Modifier un produit');
});

Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $id = (int)$id;
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $donnees = donnees_formulaire_produit();
    $fichiers = fichiers_envoyes();
    $aSupprimer = array_map('intval', (array)($_POST['supprimer_photos'] ?? []));
    $restantes = 0;
    foreach (photos_du_produit($id) as $photo) {
        if (!in_array((int)$photo['id'], $aSupprimer, true)) {
            $restantes++;
        }
    }
    $erreurs = valider_produit($donnees, $restantes + count($fichiers));
    if ($erreurs) {
        formulaire_produit($produit, $erreurs, $donnees, 'Modifier un produit');
        return;
    }
    supprimer_photos($id, $aSupprimer);
    enregistrer_photos($id, array_map('enregistrer_upload', $fichiers));
    $donnees['photo'] = photo_principale($id);
    modifier_produit($id, $donnees);
    Flight::redirect('/admin/produits');
});

Flight::route('POST /admin/produits/@id:[0-9]+/supprimer', function ($id) {
    if (!fiche_produit((int)$id)) {
        Flight::notFound();
        return;
    }
    supprimer_produit((int)$id);
    Flight::redirect('/admin/produits');
});
