<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">BIENVENUE CHEZ NOVA</span>
            <h1>Le quotidien,<br><span>en mieux.</span></h1>
            <p>
                Découvrez une sélection de produits utiles, élégants et choisis
                pour vous accompagner chaque jour.
            </p>
            <a class="btn btn-primary" href="<?= h(url('catalog')) ?>">
                Découvrir la boutique <span aria-hidden="true">→</span>
            </a>

            <div class="hero-note">
                <span class="hero-note-icon">✦</span>
                <span>Une sélection simple, des essentiels qui durent.</span>
            </div>
        </div>

        <div class="hero-art" aria-hidden="true">
            <div class="hero-orbit orbit-one"></div>
            <div class="hero-orbit orbit-two"></div>
            <div class="hero-product">
                <span class="hero-product-label">NOVA SELECTION</span>
                <div class="hero-product-shape">N</div>
                <span class="hero-product-caption">Choisissez ce qui vous inspire.</span>
            </div>
            <span class="hero-spark spark-one">✦</span>
            <span class="hero-spark spark-two">✧</span>
        </div>
    </div>
</section>

<section class="trust-strip">
    <div class="container trust-grid">
        <div><strong>01</strong><span>Une sélection soignée</span></div>
        <div><strong>02</strong><span>Des prix transparents</span></div>
        <div><strong>03</strong><span>Un panier simple et rapide</span></div>
    </div>
</section>

<section class="section container">
    <div class="section-heading">
        <div>
            <span class="eyebrow">À DÉCOUVRIR</span>
            <h2>Nos essentiels</h2>
        </div>
        <a class="text-link" href="<?= h(url('catalog')) ?>">
            Voir toute la boutique <span aria-hidden="true">→</span>
        </a>
    </div>

    <?php if ($products === []): ?>
        <div class="empty-state">
            <h3>La boutique se prépare</h3>
            <p>Les produits apparaîtront ici dès qu’ils seront disponibles.</p>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php require APP_ROOT . '/app/views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="closing-banner">
    <div class="container closing-banner-inner">
        <div>
            <span class="eyebrow">NOVA SHOP</span>
            <h2>Trouvez votre prochain essentiel.</h2>
        </div>
        <a class="btn btn-light" href="<?= h(url('catalog')) ?>">Explorer la boutique</a>
    </div>
</section>