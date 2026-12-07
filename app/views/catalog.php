<section class="page-section container">
    <div class="page-heading">
        <div>
            <span class="eyebrow">LA SÉLECTION NOVA</span>
            <h1>La boutique</h1>
            <p>Parcourez notre sélection et trouvez le produit qui vous convient.</p>
        </div>
    </div>

    <form class="catalog-filters" action="<?= h(url('catalog')) ?>" method="get">
        <input type="hidden" name="route" value="catalog">

        <label class="filter-search">
            <span class="sr-only">Rechercher</span>
            <input
                type="search"
                name="q"
                value="<?= h($query) ?>"
                placeholder="Nom, catégorie ou référence…"
                maxlength="120"
            >
        </label>

        <label>
            <span class="sr-only">Catégorie</span>
            <select name="category">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= h($category) ?>"
                        <?= $selectedCategory === $category ? 'selected' : '' ?>
                    >
                        <?= h($category) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <button class="btn btn-primary" type="submit">Rechercher</button>
    </form>

    <div class="catalog-meta">
        <p><?= count($products) ?> produit(s) trouvé(s)</p>
        <?php if ($query !== '' || $selectedCategory !== ''): ?>
            <a href="<?= h(url('catalog')) ?>">Effacer les filtres</a>
        <?php endif; ?>
    </div>

    <?php if ($products === []): ?>
        <div class="empty-state">
            <h2>Aucun produit trouvé</h2>
            <p>Essayez une autre recherche ou affichez toutes les catégories.</p>
            <a class="btn btn-secondary" href="<?= h(url('catalog')) ?>">Tout afficher</a>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php require APP_ROOT . '/app/views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>