<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>
<section class="song-form-section" aria-labelledby="register-title">
    <div class="page-heading">
        <div>
            <p class="eyebrow">Hudobná knižnica</p>
            <h1 id="register-title">Registrácia</h1>
        </div>
    </div>
    <?php if ($message !== null) { ?>
        <p role="alert"><?= e($message) ?></p>
    <?php } ?>
    <form class="song-form" method="post" action="<?= $link->url('auth.register') ?>">
        <div class="form-grid">
            <div class="form-field">
                <label for="username">Prihlasovacie meno</label>
                <input id="username" name="username" type="text" minlength="3" maxlength="40"
                       pattern="[a-zA-Z0-9._-]+" autocomplete="username" required>
            </div>
            <div class="form-field">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" autocomplete="email" required>
            </div>
            <div class="form-field">
                <label for="password">Heslo (aspoň 8 znakov)</label>
                <input id="password" name="password" type="password" minlength="8"
                       autocomplete="new-password" required>
            </div>
            <div class="form-field">
                <label for="password_confirmation">Potvrdenie hesla</label>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8"
                       autocomplete="new-password" required>
            </div>
        </div>
        <div class="form-actions">
            <button class="primary-button" type="submit">Vytvoriť účet</button>
            <a class="button" href="<?= $link->url('auth.login') ?>">Už mám účet</a>
        </div>
    </form>
</section>
