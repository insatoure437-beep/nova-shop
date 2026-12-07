<section class="page-section container">
    <div class="admin-heading">
        <div>
            <span class="eyebrow">ADMINISTRATION</span>
            <h1><?= $isEditing ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>
            <p>Les produits archivés restent associés à leurs commandes existantes.</p>
        </div>
        <a class="btn btn-secondary" href="<?= h(url('admin_products')) ?>">Retour aux produits</a>
    </div>

    <?php if ($errors !== []): ?>
        <div class="form-errors" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= h(url('admin_product_save')) ?>" method="post" class="admin-form form-stack">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= h($form['id'] ?? '') ?>">

        <div class="form-row">
            <label>
                SKU / référence
                <input
                    type="text"
                    name="sku"
                    value="<?= h($form['sku'] ?? '') ?>"
                    maxlength="64"
                    required
                >
            </label>

            <label>
                Nom du produit
                <input
                    type="text"
                    name="name"
                    value="<?= h($form['name'] ?? '') ?>"
                    maxlength="160"
                    required
                >
            </label>
        </div>

        <div class="form-row">
            <label>
                Catégorie
                <input
                    type="text"
                    name="category"
                    value="<?= h($form['category'] ?? '') ?>"
                    maxlength="80"
                    required
                >
            </label>

            <label>
                Prix (€)
                <input
                    type="number"
                    name="price"
                    value="<?= h($form['price'] ?? '') ?>"
                    min="0.01"
                    step="0.01"
                    required
                >
            </label>

            <label>
                Stock
                <input
                    type="number"
                    name="stock"
                    value="<?= h($form['stock'] ?? 0) ?>"
                    min="0"
                    max="1000000"
                    step="1"
                    required
                >
            </label>
        </div>

        <label>
            URL HTTPS de l’image <span class="optional-label">(facultatif)</span>
            <input
                type="url"
                name="image_url"
                value="<?= h($form['image_url'] ?? '') ?>"
                maxlength="500"
                placeholder="https://exemple.com/image.jpg"
            >
        </label>

        <label>
            Description
            <textarea name="description" rows="6" required><?= h($form['description'] ?? '') ?></textarea>
        </label>

        <label class="checkbox-label">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                <?= (int) ($form['is_active'] ?? 0) === 1 ? 'checked' : '' ?>
            >
            Produit visible dans la boutique
        </label>

        <button class="btn btn-primary" type="submit">
            <?= $isEditing ? 'Enregistrer les modifications' : 'Créer le produit' ?>
        </button>
    </form>
</section>