<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', '<?= CONF_GOOGLE_TAG_MANAGER; ?>');
    </script>
    <!-- End Google Tag Manager -->


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="facebook-domain-verification" content="<?= CONF_FACEBOOK_DOMAIN_VERIFICATION; ?>" />

    <?= $head; ?>

    <link rel="icon" type="image/png" href="<?= theme("/assets/images/favicon.png", CONF_VIEW_DEFAULT); ?>" />
    <link rel="stylesheet" href="<?= theme("/assets/style.css?v=" . time(), CONF_VIEW_WEB); ?>" />
</head>

    <body>
        
        <!--HEADER-->
        <?php $this->insert("includes/header"); ?>

        <!--CONTENT-->
        <main class="container main_content">
            <?= $this->section("content"); ?>
        </main>

        <!--FOOTER-->
        <?php $this->insert("includes/footer"); ?>

        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= CONF_GOOGLE_TAG_MANAGER; ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->

        <script src="<?= theme("/assets/scripts.js", CONF_VIEW_WEB); ?>"></script>
        <?= $this->section("scripts"); ?>

    </body>

<?php $this->insert("includes/lgpd", ["lgpd" => $lgpd]); ?>

</html>