<?php

/** @var string $contentHTML */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
$identity = $user->getIdentity();
$isAdmin = $identity instanceof \App\Models\User && $identity->getRole() === 'admin';
?>
<!doctype html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Hudobná knižnica a správa playlistov">
    <title><?= App\Configuration::APP_NAME ?></title>
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
    <script src="<?= $link->asset('js/script.js') ?>" defer></script>
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= $link->url('home.index') ?>" aria-label="Hudobná knižnica - úvod">
            <img class="site-logo" src="<?= $link->asset('images/logo.png') ?>" alt="">
            <span>Hudobná knižnica</span>
        </a>

        <form class="header-search" role="search">
            <label class="sr-only" for="site-search">Vyhľadávanie</label>
            <input class="search-field" id="site-search" type="search" placeholder="Hľadať">
        </form>

        <nav class="main-nav" aria-label="Hlavná navigácia">
            <a href="<?= $link->url('home.index') ?>">Katalóg</a>
            <a href="<?= $link->url('album.index') ?>">Albumy</a>
            <?php if ($isAdmin) { ?>
                <a href="<?= $link->url('admin.index') ?>">Administrácia</a>
            <?php } ?>
            <?php if ($user->isLoggedIn()) { ?>
                <span><?= e($user->getName()) ?></span>
                <form class="nav-logout" method="post" action="<?= $link->url('auth.logout') ?>">
                    <button type="submit">Odhlásiť sa</button>
                </form>
            <?php } else { ?>
                <a href="<?= $link->url('auth.login') ?>">Prihlásiť sa</a>
                <a href="<?= $link->url('auth.register') ?>">Registrácia</a>
            <?php } ?>
        </nav>
    </div>
</header>

<main>
    <?= $contentHTML ?>
</main>

<footer class="site-footer">
    <span>Pätička</span>
</footer>
</body>
</html>
