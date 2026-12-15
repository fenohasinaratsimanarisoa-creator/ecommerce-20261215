<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($categorie['nom']) ?></h2>
                    <span><?= count($produits) ?> produit(s) dans cette catégorie</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2><?= htmlspecialchars($categorie['nom']) ?></h2>
                    <span>Découvrez tous nos produits de cette catégorie.</span>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <?php if (!$produits): ?>
            <div class="col-lg-12 text-center">
                <p>Aucun produit dans cette catégorie.</p>
            </div>
            <?php endif; ?>
            <?php foreach ($produits as $p): ?>
            <div class="col-lg-4">
                <?php include __DIR__ . '/partials/carte.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
