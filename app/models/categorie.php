<?php
function liste_categories(): array
{
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}

function categories_avec_compte(): array
{
    return Flight::db()->query(
        'SELECT c.id, c.nom, COUNT(p.id) AS nb_produits
         FROM categorie c LEFT JOIN produit p ON p.categorie_id = c.id
         GROUP BY c.id, c.nom ORDER BY c.id'
    )->fetchAll();
}

function trouver_categorie(int $id): ?array
{
    $stmt = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function ajouter_categorie(string $nom): void
{
    Flight::db()->prepare('INSERT INTO categorie (nom) VALUES (?)')->execute([$nom]);
}

function modifier_categorie(int $id, string $nom): void
{
    Flight::db()->prepare('UPDATE categorie SET nom = ? WHERE id = ?')->execute([$nom, $id]);
}

function nombre_produits_categorie(int $id): int
{
    $stmt = Flight::db()->prepare('SELECT COUNT(*) FROM produit WHERE categorie_id = ?');
    $stmt->execute([$id]);
    return (int)$stmt->fetchColumn();
}

function supprimer_categorie(int $id): void
{
    Flight::db()->prepare('DELETE FROM categorie WHERE id = ?')->execute([$id]);
}
