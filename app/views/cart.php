<section class="page-section container">
    <div class="page-heading">
        <div>
            <span class="eyebrow">VOTRE SÉLECTION</span>
            <h1>Mon panier</h1>
        </div>
    </div>

    <?php if ($items === []): ?>
        <div class="empty-state">
            <div class="empty-icon">⌑</div>
            <h2>Votre panier est vide</h2>
            <p>Découvrez les produits de la boutique pour commencer.</p>
            <a class="btn btn-primary" href="<?= h(url('catalog')) ?>">Voir la boutique</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <?php foreach ($items as $item): ?>
                    <?php $product = $item['product']; ?>

                    <article class="cart-item">
                        <a
                            class="cart-item-image"
                            href="<?= h(url('product', ['id' => $product['id']])) ?>"
                        >
                            <img
                                src="<?= h(product_image_src((string) $product['image_url'])) ?>"
                                alt="<?= h($product['name']) ?>"
                            >
                        </a>

                        <div class="cart-item-info">
                            <span class="product-category"><?= h($product['category']) ?></span>
                            <h2>
                                <a href="<?= h(url('product', ['id' => $product['id']])) ?>">
                                    <?= h($product['name']) ?>
                                </a>
                            </h2>
                            <p><?= h(format_cents(decimal_to_cents($product['price']))) ?> / unité</p>
                            <p class="cart-stock">
                                Stock disponible : <?= (int) $product['stock'] ?>
                            </p>
                        </div>

                        <div class="cart-item-controls">
                            <form action="<?= h(url('cart_update')) ?>" method="post" class="quantity-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <label>
                                    <span class="sr-only">Quantité de <?= h($product['name']) ?></span>
                                    <input
                                        type="number"
                                        name="quantity"
                                        min="0"
                                        max="<?= min(99, (int) $product['stock']) ?>"
                                        value="<?= (int) $item['quantity'] ?>"
                                    >
                                </label>
                                <button class="text-link-button" type="submit">Mettre à jour</button>
                            </form>

                            <form action="<?= h(url('cart_remove')) ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <button class="remove-button" type="submit">Retirer</button>
                            </form>
                        </div>

                        <strong class="cart-line-total">
                            <?= h(format_cents((int) $item['line_total_cents'])) ?>
                        </strong>
                    </article>
                <?php endforeach; ?>

                <a class="back-link" href="<?= h(url('catalog')) ?>">← Continuer mes achats</a>
            </div>

            <aside class="cart-summary">
                <span class="eyebrow">RÉCAPITULATIF</span>
                <h2>Votre commande</h2>

                <div class="summary-line">
                    <span>Sous-total</span>
                    <strong><?= h(format_cents($subtotalCents)) ?></strong>
                </div>
                <div class="summary-line">
                    <span>Livraison</span>
                    <span>À confirmer</span>
                </div>
                <p class="summary-note">
                    Le total présenté ici correspond aux produits. Aucun paiement en ligne
                    n’est traité dans cette version.
                </p>

                <a class="btn btn-primary btn-full" href="<?= h(url('checkout')) ?>">
                    Passer la commande
                </a>
            </aside>
        </div>
    <?php endif; ?>
</section>