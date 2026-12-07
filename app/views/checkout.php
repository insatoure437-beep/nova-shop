<section class="page-section container">
    <div class="page-heading">
        <div>
            <span class="eyebrow">DERNIÈRE ÉTAPE</span>
            <h1>Finaliser la commande</h1>
            <p>Renseignez les informations de livraison pour enregistrer votre commande.</p>
        </div>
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

    <div class="checkout-layout">
        <form action="<?= h(url('checkout')) ?>" method="post" class="checkout-form form-stack">
            <?= csrf_field() ?>

            <div class="form-section">
                <h2>Coordonnées</h2>

                <label>
                    Nom complet
                    <input
                        type="text"
                        name="name"
                        value="<?= h($old['name'] ?? '') ?>"
                        maxlength="120"
                        autocomplete="name"
                        required
                    >
                </label>

                <label>
                    Adresse e-mail
                    <input
                        type="email"
                        name="email"
                        value="<?= h($old['email'] ?? '') ?>"
                        maxlength="190"
                        autocomplete="email"
                        required
                    >
                </label>

                <label>
                    Téléphone <span class="optional-label">(facultatif)</span>
                    <input
                        type="tel"
                        name="phone"
                        value="<?= h($old['phone'] ?? '') ?>"
                        maxlength="30"
                        autocomplete="tel"
                    >
                </label>
            </div>

            <div class="form-section">
                <h2>Adresse de livraison</h2>

                <label>
                    Adresse
                    <input
                        type="text"
                        name="address"
                        value="<?= h($old['address'] ?? '') ?>"
                        maxlength="255"
                        autocomplete="street-address"
                        required
                    >
                </label>

                <div class="form-row">
                    <label>
                        Ville
                        <input
                            type="text"
                            name="city"
                            value="<?= h($old['city'] ?? '') ?>"
                            maxlength="120"
                            autocomplete="address-level2"
                            required
                        >
                    </label>

                    <label>
                        Code postal
                        <input
                            type="text"
                            name="postal_code"
                            value="<?= h($old['postal_code'] ?? '') ?>"
                            maxlength="20"
                            autocomplete="postal-code"
                            required
                        >
                    </label>
                </div>
            </div>

            <button class="btn btn-primary btn-full" type="submit">
                Confirmer la commande
            </button>

            <p class="form-footnote">
                Cette version enregistre la commande, mais ne traite pas de paiement.
            </p>
        </form>

        <aside class="cart-summary checkout-summary">
            <span class="eyebrow">VOTRE SÉLECTION</span>
            <h2>Récapitulatif</h2>

            <?php foreach ($items as $item): ?>
                <div class="summary-product">
                    <div>
                        <strong><?= h($item['product']['name']) ?></strong>
                        <span>Quantité : <?= (int) $item['quantity'] ?></span>
                    </div>
                    <strong><?= h(format_cents((int) $item['line_total_cents'])) ?></strong>
                </div>
            <?php endforeach; ?>

            <div class="summary-line summary-total">
                <span>Total des produits</span>
                <strong><?= h(format_cents($subtotalCents)) ?></strong>
            </div>
        </aside>
    </div>
</section>