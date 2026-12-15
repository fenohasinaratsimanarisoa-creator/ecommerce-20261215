<?php
function liste_categories(): array
{
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}

function trouver_categorie(int $id): ?array
{
    $stmt = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
