<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';
require __DIR__ . '/../app/models/upload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

function page(string $vue, array $donnees = [], string $titre = 'Hexashop'): void
{
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

function page_admin(string $vue, array $donnees = [], string $titre = 'Admin'): void
{
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('admin/layout', ['titre' => $titre]);
}

Flight::map('notFound', function () {
    http_response_code(404);
    Flight::response()->status(404);
    page('404', [], 'Page introuvable');
});

require __DIR__ . '/../app/routes/front.php';
require __DIR__ . '/../app/routes/admin.php';
require __DIR__ . '/../app/routes/admin_categories.php';

Flight::start();
