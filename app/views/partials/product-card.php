<article class="product-card reveal">
    <a class="product-image" href="<?= h(url('product', ['id' => $product['id']])) ?>">
        <img
            src="<?= h(product_image_src((string) $product['image_url'])) ?>"
            alt="<?= h($product['name']) ?>"
            loading="lazy"
        >
        <span class="product-category"><?= h($product['category']) ?></span>
    </a>

    <div class="product-card-body">
        <a class="product-card-title" href="<?= h(url('product', ['id' => $product['id']])) ?>">
            <?= h($product['name']) ?>
        </a>

        <div class="product-card-bottom">
            <strong class="product-price">
                <?= h(format_cents(decimal_to_cents($product['price']))) ?>
            </strong>

            <?php if ((int) $product['stock'] > 0): ?>
                <form action="<?= h(url('cart_add')) ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button class="icon-button" type="submit" aria-label="Ajouter au panier">
                        +
                    </button>
                </form>
            <?php else: ?>
                <span class="stock-empty">Épuisé</span>
            <?php endif; ?>
        </div>
    </div>
</article>