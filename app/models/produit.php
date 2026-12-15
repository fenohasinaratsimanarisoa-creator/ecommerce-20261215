<?php
function produits_par_categorie(int $idCategorie): array
{
    $stmt = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $stmt->execute([$idCategorie]);
    return $stmt->fetchAll();
}

function fiche_produit(int $id): ?array
{
    $stmt = Flight::db()->prepare('SELECT * FROM produit WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function photos_du_produit(int $idProduit): array
{
    $stmt = Flight::db()->prepare('SELECT * FROM photo_produit WHERE produit_id = ? ORDER BY id');
    $stmt->execute([$idProduit]);
    return $stmt->fetchAll();
}

function tous_les_produits(): array
{
    return Flight::db()->query(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p LEFT JOIN categorie c ON c.id = p.categorie_id
         ORDER BY p.id'
    )->fetchAll();
}

function ajouter_produit(array $d): int
{
    $stmt = Flight::db()->prepare(
        'INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$d['nom'], (float)$d['prix'], $d['description'], $d['note'], $d['photo'], $d['categorie_id']]);
    return (int)Flight::db()->lastInsertId();
}

function modifier_produit(int $id, array $d): void
{
    $stmt = Flight::db()->prepare(
        'UPDATE produit SET nom = ?, prix = ?, description = ?, note = ?, categorie_id = ?, photo = ? WHERE id = ?'
    );
    $stmt->execute([$d['nom'], (float)$d['prix'], $d['description'], $d['note'], $d['categorie_id'], $d['photo'], $id]);
}

function enregistrer_photos(int $idProduit, array $noms): void
{
    $stmt = Flight::db()->prepare('INSERT INTO photo_produit (produit_id, fichier) VALUES (?, ?)');
    foreach ($noms as $nom) {
        $stmt->execute([$idProduit, $nom]);
    }
}

function supprimer_photos(int $idProduit, array $ids): void
{
    $select = Flight::db()->prepare('SELECT fichier FROM photo_produit WHERE id = ? AND produit_id = ?');
    $delete = Flight::db()->prepare('DELETE FROM photo_produit WHERE id = ? AND produit_id = ?');
    foreach ($ids as $id) {
        $select->execute([$id, $idProduit]);
        $fichier = $select->fetchColumn();
        if ($fichier !== false) {
            supprimer_fichier_upload($fichier);
            $delete->execute([$id, $idProduit]);
        }
    }
}

function photo_principale(int $idProduit): ?string
{
    $stmt = Flight::db()->prepare('SELECT fichier FROM photo_produit WHERE produit_id = ? ORDER BY id LIMIT 1');
    $stmt->execute([$idProduit]);
    $fichier = $stmt->fetchColumn();
    return $fichier === false ? null : $fichier;
}

function supprimer_produit(int $id): void
{
    $pdo = Flight::db();
    foreach (photos_du_produit($id) as $photo) {
        supprimer_fichier_upload($photo['fichier']);
    }
    $pdo->prepare('DELETE FROM photo_produit WHERE produit_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM produit WHERE id = ?')->execute([$id]);
}

function valider_produit(array $d, int $nbPhotos): array
{
    $erreurs = [];
    if ($d['nom'] === '') {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    }
    if (!is_numeric($d['prix']) || (float)$d['prix'] <= 0) {
        $erreurs['prix'] = 'Le prix doit être un nombre supérieur à 0.';
    }
    if ($d['note'] < 1 || $d['note'] > 5) {
        $erreurs['note'] = 'La note doit être comprise entre 1 et 5.';
    }
    if (trouver_categorie($d['categorie_id']) === null) {
        $erreurs['categorie_id'] = 'Choisissez une catégorie valide.';
    }
    if ($nbPhotos < 2) {
        $erreurs['photos'] = 'Il faut au moins 2 photos (jpg, png, gif ou webp).';
    }
    return $erreurs;
}
