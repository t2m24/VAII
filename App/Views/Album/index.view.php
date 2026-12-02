<?php

/** @var \App\Models\Album[] $albums */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
$identity = $user->getIdentity();
?>
<section class="catalog" aria-labelledby="album-title">
    <div class="page-heading">
        <div>
            <p class="eyebrow">Hudobná knižnica</p>
            <h1 id="album-title">Albumy</h1>
        </div>
        <?php if ($user->isLoggedIn()) { ?>
            <a class="button primary-button" href="<?= $link->url('album.create') ?>">Pridať nový album</a>
        <?php } ?>
    </div>

    <?php if (count($albums) === 0) { ?>
        <div class="empty-state">
            <p>V knižnici zatiaľ nie sú žiadne albumy.</p>
            <?php if ($user->isLoggedIn()) { ?>
                <a href="<?= $link->url('album.create') ?>">Pridajte prvý album</a>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="song-table-wrapper">
            <table class="song-table">
                <caption class="sr-only">Zoznam albumov</caption>
                <thead>
                <tr>
                    <th scope="col">Názov</th>
                    <th scope="col">Interpret</th>
                    <th scope="col">Rok vydania</th>
                    <th scope="col">Počet skladieb</th>
                    <?php if ($user->isLoggedIn()) { ?>
                        <th scope="col"><span class="sr-only">Akcie</span></th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($albums as $album) { ?>
                    <?php $songCount = count($album->getSongs()); ?>
                    <?php $canManage = $identity instanceof \App\Models\User
                        && ($identity->getRole() === 'admin'
                            || ($album->user_id !== null && (int)$album->user_id === (int)$identity->id)); ?>
                    <tr>
                        <th scope="row">
                            <a class="song-link" href="<?= $link->url('album.show', ['id' => $album->id]) ?>">
                                <?= e($album->title) ?>
                            </a>
                        </th>
                        <td><?= e($album->artist) ?></td>
                        <td><?= e($album->release_year ?? '—') ?></td>
                        <td><?= e($songCount) ?></td>
                        <?php if ($user->isLoggedIn()) { ?>
                            <td class="table-actions">
                                <?php if ($canManage) { ?>
                                    <a class="button small-button" href="<?= $link->url('album.edit', ['id' => $album->id]) ?>">
                                        Upraviť
                                    </a>
                                    <form method="post" action="<?= $link->url('album.delete', ['id' => $album->id]) ?>">
                                        <button class="small-button danger-button" type="submit">Vymazať</button>
                                    </form>
                                <?php } ?>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
