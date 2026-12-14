
<?php
$pageTitle = 'Services';
$activePage = 'services';
require __DIR__ . '/includes/header.php';
?>

<main class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>

    <section class="page-heading">
        <p class="eyebrow">What We Offer</p>
        <h1>Our Services</h1>
        <p>Explore our learning and development services.</p>
    </section>

    <section class="content-grid">
        <article class="panel">
            <h2>Technical Training</h2>
            <p>Learn web development and modern technologies.</p>
        </article>

        <article class="panel">
            <h2>Project Practice</h2>
            <p>Improve your coding skills through practical projects.</p>
        </article>

        <article class="panel">
            <h2>Career Guidance</h2>
            <p>Get support for your professional development.</p>
        </article>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
