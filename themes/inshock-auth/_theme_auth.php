<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="facebook-domain-verification" content="" />
        <?= $head; ?>
        <link rel="icon" type="image/png" href="<?= theme("/assets/images/favicon.png", CONF_VIEW_DEFAULT); ?>" />
        <!-- Load Material Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link rel="stylesheet" href="<?= theme("/assets/style.css", CONF_VIEW_AUTH); ?>" />
        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>

    <!-- MESSAGE LOADER -->
    <?php $this->insert("components/message-loader"); ?>


    <body>

        <!--HEADER-->
        <header></header>

        <!--CONTENT-->
        <main>
            <?= $this->section("content"); ?>
        </main>

        <!--FOOTER-->
        <footer></footer>

        <script src="<?= theme("/assets/scripts.js", CONF_VIEW_AUTH); ?>"></script>

        <!-- Auth scripts -->
        <script src="<?= theme("/assets/js/auth.js", CONF_VIEW_AUTH); ?>"></script>

        <?= $this->section("scripts"); ?>

    </body>

</html>