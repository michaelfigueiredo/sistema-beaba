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
        })(window, document, 'script', 'dataLayer', 'GTM-K8CVCH3');
    </script>
    <!-- End Google Tag Manager -->


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="facebook-domain-verification" content="<?= CONF_FACEBOOK_DOMAIN_VERIFICATION; ?>" />

    <?= $head; ?>

    <link rel="icon" type="image/png" href="<?= theme("/assets/images/favicon.png"); ?>" />
    <link rel="stylesheet" href="<?= theme("/assets/style.css?v=" . time(), CONF_VIEW_WEB); ?>" />
</head>

    <body>
        
        <!--HEADER-->
        <?php $this->insert("includes/header.php"); ?>

        <!--CONTENT-->
        <main class="container main_content">
            <?= $this->section("content"); ?>
        </main>

        <!--FOOTER-->
        <?php $this->insert("includes/footer.php"); ?>

        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K8CVCH3" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->

        <script src="<?= theme("/assets/scripts.js", CONF_VIEW_WEB); ?>"></script>
        <?= $this->section("scripts"); ?>

    </body>

<?php $this->insert("includes/lgpd.php"); ?>

</html>