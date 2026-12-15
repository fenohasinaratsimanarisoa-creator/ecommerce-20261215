<?php
$images = $photos ? array_column($photos, 'fichier') : [$produit['photo']];
?>
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                    <span>Fiche produit</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <?php foreach ($images as $image): ?>
                    <img src="<?= htmlspecialchars(url_photo($image)) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= htmlspecialchars($produit['nom']) ?></h4>
                    <span class="price">$<?= number_format((float)$produit['prix'], 2) ?></span>
                    <ul class="stars">
                        <?php for ($i = 0; $i < (int)$produit['note']; $i++): ?>
                        <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>
                    <span><?= nl2br(htmlspecialchars((string)$produit['description'])) ?></span>
                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>No. of Orders</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus"><input type="number" step="1" min="1" max="" name="quantity" value="1" title="Qty" class="input-text qty text" size="4" pattern="" inputmode=""><input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>
                    <div class="total">
                        <h4 id="total"></h4>
                        <div class="main-border-button"><a href="/categorie/<?= (int)$produit['categorie_id'] ?>">Retour à la catégorie</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
window.addEventListener('load', function () {
    var prix = <?= json_encode((float)$produit['prix']) ?>;
    function majTotal() {
        var q = parseInt($('.qty').val(), 10);
        if (isNaN(q) || q < 1) { q = 1; }
        $('#total').text('Total: $' + (prix * q).toFixed(2));
    }
    $(document).on('click', '.plus, .minus', function () { setTimeout(majTotal, 0); });
    $('.qty').on('input change', majTotal);
    majTotal();
});
</script>
