<?php
function liste_categories(): array
{
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}
