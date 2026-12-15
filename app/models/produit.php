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
