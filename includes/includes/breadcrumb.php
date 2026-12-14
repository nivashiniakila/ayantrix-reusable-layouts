
<?php
$breadcrumbLabel = $pageTitle ?? 'Home';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">

    <a href="index.php">Home</a>

    <?php if (($activePage ?? 'home') !== 'home'): ?>

        <span aria-hidden="true">/</span>

        <span aria-current="page">
            <?= htmlspecialchars($breadcrumbLabel, ENT_QUOTES, 'UTF-8') ?>
        </span>

    <?php endif; ?>

</nav>
