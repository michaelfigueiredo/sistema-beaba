<?php $this->layout("_theme", ["head" => $head]); ?>

<article class="error">
    <header>
        <p><?= $error->title; ?></p>
        <h1>&bull; <?= $error->code; ?> &bull;</h1>
        <p><?= $error->message; ?></p>

        <?php if ($error->link) : ?>
            <a class="btn btn-primary mt-5" title="<?= $error->link_title; ?>" href="<?= $error->link; ?>"><?= $error->link_title; ?></a>
        <?php endif; ?>
    </header>
</article>