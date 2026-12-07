<section class="page-section container">
    <div class="admin-heading">
        <div>
            <span class="eyebrow">ADMINISTRATION</span>
            <h1>Commandes</h1>
            <p>Consultez les commandes et mettez à jour leur statut.</p>
        </div>

        <a class="btn btn-secondary" href="<?= h(url('admin')) ?>">
            Tableau de bord
        </a>
    </div>

    <?php if ($orders === []): ?>
        <div class="empty-state">
            <h2>Aucune commande</h2>
            <p>Les commandes enregistrées apparaîtront ici.</p>
        </div>
    <?php else: ?>
        <div class="admin-order-list">
            <?php foreach ($orders as $order): ?>
                <article class="admin-order-card">
                    <div class="admin-order-header">
                        <div>
                            <span class="eyebrow">
                                COMMANDE #<?= (int) $order['id'] ?>
                            </span>

                            <h2><?= h($order['customer_name']) ?></h2>

                            <p>
                                <?= h($order['customer_email']) ?>
                                <?php if ($order['phone'] !== ''): ?>
                                    · <?= h($order['phone']) ?>
                                <?php endif; ?>
                            </p>
                        </div>

                        <div class="admin-order-status">
                            <span class="status-badge status-<?= h($order['status']) ?>">
                                <?= h(order_status_label($order['status'])) ?>
                            </span>

                            <span class="muted">
                                <?= h(date('d/m/Y à H:i', strtotime($order['created_at']))) ?>
                            </span>
                        </div>
                    </div>

                    <div class="admin-shipping">
                        <strong>Adresse de livraison</strong>
                        <span>
                            <?= h($order['shipping_address']) ?>,
                            <?= h($order['shipping_postal_code']) ?>
                            <?= h($order['shipping_city']) ?>
                        </span>
                    </div>

                    <div class="admin-order-items">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="order-item-line">
                                <span>
                                    <?= h($item['product_name']) ?>
                                    <span class="muted">
                                        × <?= (int) $item['quantity'] ?>
                                    </span>
                                </span>

                                <strong>
                                    <?= h(format_cents(decimal_to_cents($item['line_total']))) ?>
                                </strong>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="admin-order-footer">
                        <div class="order-card-total">
                            <span>Total</span>
                            <strong>
                                <?= h(format_cents(decimal_to_cents($order['total']))) ?>
                            </strong>
                        </div>

                        <?php $options = order_transition_options($order['status']); ?>

                        <?php if ($options !== []): ?>
                            <form
                                action="<?= h(url('admin_order_update')) ?>"
                                method="post"
                                class="order-status-form"
                            >
                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?= (int) $order['id'] ?>"
                                >

                                <label>
                                    <span class="sr-only">Nouveau statut</span>

                                    <select name="status" required>
                                        <?php foreach ($options as $option): ?>
                                            <option value="<?= h($option) ?>">
                                                <?= h(order_status_label($option)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>

                                <button class="btn btn-small btn-secondary" type="submit">
                                    Mettre à jour
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>