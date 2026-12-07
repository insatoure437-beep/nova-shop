<section class="page-section container">
    <div class="admin-heading">
        <div>
            <span class="eyebrow">ESPACE ADMINISTRATEUR</span>
            <h1>Tableau de bord</h1>
            <p>Vue d’ensemble de votre boutique NOVA SHOP.</p>
        </div>
        <div class="admin-heading-actions">
            <a class="btn btn-secondary" href="<?= h(url('admin_products')) ?>">Gérer les produits</a>
            <a class="btn btn-primary" href="<?= h(url('admin_orders')) ?>">Gérer les commandes</a>
        </div>
    </div>

    <div class="stats-grid">
        <article class="stat-card">
            <span>Produits actifs</span>
            <strong><?= (int) $activeProductCount ?></strong>
            <a href="<?= h(url('admin_products')) ?>">Voir les produits →</a>
        </article>

        <article class="stat-card">
            <span>Comptes utilisateurs</span>
            <strong><?= (int) $userCount ?></strong>
            <span class="stat-caption">Clients et administrateurs</span>
        </article>

        <article class="stat-card">
            <span>Commandes en attente</span>
            <strong><?= (int) $orderCounts['pending'] ?></strong>
            <a href="<?= h(url('admin_orders')) ?>">Voir les commandes →</a>
        </article>

        <article class="stat-card">
            <span>Commandes terminées</span>
            <strong><?= (int) $orderCounts['completed'] ?></strong>
            <span class="stat-caption">Commandes complétées</span>
        </article>
    </div>

    <div class="section-heading admin-section-heading">
        <div>
            <span class="eyebrow">ACTIVITÉ RÉCENTE</span>
            <h2>Dernières commandes</h2>
        </div>
        <a class="text-link" href="<?= h(url('admin_orders')) ?>">Tout voir →</a>
    </div>

    <?php if ($recentOrders === []): ?>
        <div class="empty-state">
            <p>Les commandes apparaîtront ici lorsqu’un client en passera une.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Commande</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>#<?= (int) $order['id'] ?></td>
                            <td>
                                <?= h($order['customer_name']) ?><br>
                                <span class="muted"><?= h($order['customer_email']) ?></span>
                            </td>
                            <td><?= h(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
                            <td>
                                <span class="status-badge status-<?= h($order['status']) ?>">
                                    <?= h(order_status_label($order['status'])) ?>
                                </span>
                            </td>
                            <td><?= h(format_cents(decimal_to_cents($order['total']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>