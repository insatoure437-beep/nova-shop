<section class="page-section container">
    <a class="back-link" href="<?= h(url('catalog')) ?>">← Retour à la boutique</a>

    <div class="product-detail">
        <div class="product-detail-image">
            <img
                src="<?= h(product_image_src((string) $product['image_url'])) ?>"
                alt="<?= h($product['name']) ?>"
            >
        </div>

        <div class="product-detail-info">
            <span class="eyebrow"><?= h($product['category']) ?></span>
            <h1><?= h($product['name']) ?></h1>
            <p class="detail-price">
                <?= h(format_cents(decimal_to_cents($product['price']))) ?>
            </p>

            <div class="product-description">
                <?= nl2br(h($product['description'])) ?>
            </div>

            <?php if ((int) $product['stock'] > 0): ?>
                <p class="stock-note">
                    En stock : <?= (int) $product['stock'] ?> unité(s)
                </p>

                <form action="<?= h(url('cart_add')) ?>" method="post" class="add-to-cart-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                    <label>
                        Quantité
                        <input
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="<?= min(99, (int) $product['stock']) ?>"
                        >
                    </label>

                    <button class="btn btn-primary" type="submit">
                        Ajouter au panier
                    </button>
                </form>
            <?php else: ?>
                <p class="stock-empty stock-empty-large">Ce produit est épuisé.</p>
            <?php endif; ?>

            <div class="product-reassurance">
                <span>✓ Prix affiché en euros</span>
                <span>✓ Quantité vérifiée au passage en caisse</span>
            </div>
        </div>
    </div>
</section>