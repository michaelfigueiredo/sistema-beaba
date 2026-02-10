<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="facebook-domain-verification" content="" />

        <?= $head; ?>

        <link rel="icon" type="image/png" href="<?= theme("/assets/images/favicon.png", CONF_VIEW_ERROR); ?>" />
        <link rel="stylesheet" href="<?= theme("/assets/style.css?v=" . time(), CONF_VIEW_ERROR); ?>" />
    </head>

    <body>

        <!--HEADER-->
        <header></header>

        <!--CONTENT-->
        <main>
            <?= $this->section("content"); ?>
        </main>

        <!--FOOTER-->
        <footer></footer>

        <script src="<?= theme("/assets/scripts.js?v=" . time(), CONF_VIEW_ERROR); ?>"></script>
        <?= $this->section("scripts"); ?>

    </body>

</html>