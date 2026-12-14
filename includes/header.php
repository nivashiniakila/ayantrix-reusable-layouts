
<?php
$pageTitle = $pageTitle ?? 'Ayantrix';
$activePage = $activePage ?? 'home';

$navigation = [
    'home' => ['label' => 'Home', 'url' => 'index.php'],
    'services' => ['label' => 'Services', 'url' => 'services.php'],
    'about' => ['label' => 'About', 'url' => 'about.php'],
    'contact' => ['label' => 'Contact', 'url' => 'contact.php'],
    'booking' => ['label' => 'Booking', 'url' => 'booking.php']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle) ?> | Ayantrix Solutions
    </title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="site-header">
    <div class="container header-inner">

        <a href="index.php" class="brand">
            AYANTRIX
            <span>Solutions</span>
        </a>

        <nav class="main-nav" aria-label="Main Navigation">

            <?php foreach ($navigation as $key => $item): ?>

                <a href="<?= htmlspecialchars($item['url']) ?>"
                   class="<?= $activePage === $key ? 'active' : '' ?>"
                   <?= $activePage === $key ? 'aria-current="page"' : '' ?>>

                    <?= htmlspecialchars($item['label']) ?>

                </a>

            <?php endforeach; ?>

        </nav>

    </div>
</header>
