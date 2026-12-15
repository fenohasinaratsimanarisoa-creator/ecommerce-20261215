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
