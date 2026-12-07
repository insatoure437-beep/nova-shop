<?php
$flash = pull_flash();
$user = current_user();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="NOVA SHOP, une sélection de produits pour le quotidien.">
    <title><?= h($title) ?> — NOVA SHOP</title>
    <link rel="stylesheet" href="<?= h(asset('css/style.css')) ?>">
    <script defer src="<?= h(asset('js/app.js')) ?>"></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= h(url('home')) ?>" aria-label="NOVA SHOP, accueil">
            <span class="brand-mark">N</span>
            <span class="brand-name">NOVA <strong>SHOP</strong></span>
        </a>

        <button
            class="menu-toggle"
            type="button"
            data-menu-toggle
            aria-expanded="false"
            aria-controls="header-menu"
            aria-label="Ouvrir le menu"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="header-menu" id="header-menu" data-menu>
            <nav class="main-nav" aria-label="Navigation principale">
                <a href="<?= h(url('home')) ?>">Accueil</a>
                <a href="<?= h(url('catalog')) ?>">Boutique</a>

                <?php if ($user !== null): ?>
                    <a href="<?= h(url('orders')) ?>">Mes commandes</a>

                    <?php if (($user['role'] ?? '') === 'admin'): ?>
                        <a href="<?= h(url('admin')) ?>">Administration</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            <div class="header-actions">
                <form class="header-search" action="<?= h(url('catalog')) ?>" method="get">
                    <input type="hidden" name="route" value="catalog">
                    <label class="sr-only" for="header-search">Rechercher un produit</label>
                    <input
                        id="header-search"
                        type="search"
                        name="q"
                        placeholder="Rechercher…"
                    >
                    <button type="submit" aria-label="Lancer la recherche">⌕</button>
                </form>

                <a class="cart-link" href="<?= h(url('cart')) ?>">
                    Panier
                    <span class="cart-count"><?= cart_count() ?></span>
                </a>

                <?php if ($user !== null): ?>
                    <span class="header-user">Bonjour, <?= h($user['name']) ?></span>
                    <form action="<?= h(url('logout')) ?>" method="post" class="logout-form">
                        <?= csrf_field() ?>
                        <button class="text-button" type="submit">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a class="login-link" href="<?= h(url('login')) ?>">Connexion</a>
                    <a class="btn btn-small btn-primary" href="<?= h(url('register')) ?>">
                        Créer un compte
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<?php if ($flash !== null): ?>
    <div class="container flash-wrap">
        <div class="flash flash-<?= h($flash['type']) ?>" role="status">
            <p><?= h($flash['message']) ?></p>
            <button type="button" aria-label="Fermer le message" data-flash-close>×</button>
        </div>
    </div>
<?php endif; ?>

<main id="main-content">
    <?php require $viewFile; ?>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <a class="brand brand-footer" href="<?= h(url('home')) ?>">
            <span class="brand-mark">N</span>
            <span class="brand-name">NOVA <strong>SHOP</strong></span>
        </a>
        <p>Une sélection pensée pour votre quotidien.</p>
        <span>© <?= date('Y') ?> NOVA SHOP</span>
    </div>
</footer>
</body>
</html>