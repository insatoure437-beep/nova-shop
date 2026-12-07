<section class="page-section container">
    <div class="page-heading">
        <div>
            <span class="eyebrow">VOTRE COMPTE</span>
            <h1>Mes commandes</h1>
        </div>
        <a class="btn btn-secondary" href="<?= h(url('catalog')) ?>">Continuer mes achats</a>
    </div>

    <?php if ($orders === []): ?>
        <div class="empty-state">
            <h2>Aucune commande pour le moment</h2>
            <p>Vos commandes apparaîtront ici après leur validation.</p>
            <a class="btn btn-primary" href="<?= h(url('catalog')) ?>">Découvrir la boutique</a>
        </div>
    <?php else: ?>
        <div class="order-list">
            <?php foreach ($orders as $order): ?>
                <article class="order-card">
                    <div class="order-card-header">
                        <div>
                            <span class="eyebrow">COMMANDE #<?= (int) $order['id'] ?></span>
                            <h2><?= h(date('d/m/Y à H:i', strtotime($order['created_at']))) ?></h2>
                        </div>
                        <span class="status-badge status-<?= h($order['status']) ?>">
                            <?= h(order_status_label($order['status'])) ?>
                        </span>
                    </div>

                    <div class="order-items">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="order-item-line">
                                <span>
                                    <?= h($item['product_name']) ?>
                                    <span class="muted">× <?= (int) $item['quantity'] ?></span>
                                </span>
                                <strong>
                                    <?= h(format_cents(decimal_to_cents($item['line_total']))) ?>
                                </strong>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-card-total">
                        <span>Total</span>
                        <strong><?= h(format_cents(decimal_to_cents($order['total']))) ?></strong>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>