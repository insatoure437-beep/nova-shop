<section class="error-page container">
    <span class="error-code">500</span>
    <h1>Une erreur est survenue</h1>
    <p>La page n’a pas pu être chargée. Réessayez dans quelques instants.</p>

    <?php if (!empty($debugMessage)): ?>
        <pre class="debug-message"><?= h($debugMessage) ?></pre>
    <?php endif; ?>

    <a class="btn btn-primary" href="<?= h(url('home')) ?>">
        Retour à l’accueil
    </a>
</section>