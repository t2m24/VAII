<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>
<section class="song-form-section" aria-labelledby="login-title">
    <div class="page-heading">
        <div>
            <p class="eyebrow">Hudobná knižnica</p>
            <h1 id="login-title">Prihlásenie</h1>
        </div>
    </div>
    <?php if ($message !== null) { ?>
        <p role="alert"><?= e($message) ?></p>
    <?php } ?>
    <form class="song-form" method="post" action="<?= $link->url('auth.login') ?>">
        <div class="form-grid">
            <div class="form-field">
                <label for="login">Prihlasovacie meno alebo e-mail</label>
                <input id="login" name="login" type="text" autocomplete="username" required autofocus>
            </div>
            <div class="form-field">
                <label for="password">Heslo</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
        </div>
        <div class="form-actions">
            <button class="primary-button" type="submit">Prihlásiť sa</button>
            <a class="button" href="<?= $link->url('auth.register') ?>">Vytvoriť účet</a>
        </div>
    </form>
</section>
