<section class="page-section container">
    <div class="admin-heading">
        <div>
            <span class="eyebrow">ADMINISTRATION</span>
            <h1>Produits</h1>
            <p>Ajoutez, modifiez ou archivez les produits de la boutique.</p>
        </div>
        <a class="btn btn-primary" href="<?= h(url('admin_product_form')) ?>">
            + Ajouter un produit
        </a>
    </div>

    <form class="admin-search" action="<?= h(url('admin_products')) ?>" method="get">
        <input type="hidden" name="route" value="admin_products">
        <label class="sr-only" for="admin-product-search">Rechercher un produit</label>
        <input
            id="admin-product-search"
            type="search"
            name="q"
            value="<?= h($query) ?>"
            placeholder="Rechercher par nom, référence ou catégorie…"
            maxlength="120"
        >
        <button class="btn btn-secondary" type="submit">Rechercher</button>
    </form>

    <?php if ($products === []): ?>
        <div class="empty-state">
            <h2>Aucun produit trouvé</h2>
            <p>Essayez une autre recherche ou ajoutez un produit.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table product-admin-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>SKU</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>État</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div class="admin-product-name">
                                    <img
                                        src="<?= h(product_image_src((string) $product['image_url'])) ?>"
                                        alt=""
                                    >
                                    <strong><?= h($product['name']) ?></strong>
                                </div>
                            </td>
                            <td><?= h($product['sku']) ?></td>
                            <td><?= h($product['category']) ?></td>
                            <td><?= h(format_cents(decimal_to_cents($product['price']))) ?></td>
                            <td><?= (int) $product['stock'] ?></td>
                            <td>
                                <span class="status-badge <?= (int) $product['is_active'] === 1 ? 'status-active' : 'status-inactive' ?>">
                                    <?= (int) $product['is_active'] === 1 ? 'Actif' : 'Archivé' ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a
                                        class="text-link"
                                        href="<?= h(url('admin_product_form', ['id' => $product['id']])) ?>"
                                    >
                                        Modifier
                                    </a>

                                    <form action="<?= h(url('admin_product_toggle')) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                        <input
                                            type="hidden"
                                            name="is_active"
                                            value="<?= (int) $product['is_active'] === 1 ? '0' : '1' ?>"
                                        >
                                        <button class="text-button" type="submit">
                                            <?= (int) $product['is_active'] === 1 ? 'Archiver' : 'Activer' ?>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>