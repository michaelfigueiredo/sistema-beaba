<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <?= $head; ?>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="<?= theme("/assets/images/favicon.png", CONF_VIEW_DEFAULT); ?>" />
    <!-- Load Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Load CSS -->
    <link rel="stylesheet" href="<?= theme("/assets/style.css", CONF_VIEW_APP); ?>" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>


<body data-base="<?= url("app/"); ?>">
    <?= $this->section("content"); ?>

    <script src="<?= theme("/assets/scripts.js", CONF_VIEW_APP); ?>"></script>
    <script src="https://player.vimeo.com/api/player.js"></script>
    <!-- Chart.js for charts and graphs -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <?= $this->section("scripts"); ?>
</body>

</html>
