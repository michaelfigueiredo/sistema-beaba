<!DOCTYPE html>
<html lang="pt-br" data-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">

        <?= $head; ?>

        <link rel="icon" type="image/png" href="<?= theme("/assets/images/favicon.png", CONF_VIEW_DEFAULT); ?>" />

        <!-- Load Material Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

        <!-- Load CSS -->
        <link rel="stylesheet" href="<?= theme("/assets/style.css", CONF_VIEW_COMPANY); ?>" />
        <!-- Dark Mode CSS -->
        <link rel="stylesheet" href="<?= theme("/assets/css/darkmode.css", CONF_VIEW_COMPANY); ?>" />
        <!-- Dashboard Customization CSS -->
        <link rel="stylesheet" href="<?= theme("/assets/css/dashboard-company.css", CONF_VIEW_COMPANY); ?>" />
    </head>

    <body data-base="<?= url(); ?>">

        <!--CONTENT-->
        <main>
            <!--MENU LATERAL-->
            <?= $this->insert("includes/sidebar"); ?>

            <!--HEADER-->
            <?= $this->insert("includes/header"); ?>
            
            <!--CONTENT-->
            <div class="main">
                <?= $this->section("content"); ?>
            </div>
        </main>

        <script src="<?= theme("/assets/scripts.js", CONF_VIEW_COMPANY); ?>"></script>
        <?= $this->section("scripts"); ?>
    </body>

</html>