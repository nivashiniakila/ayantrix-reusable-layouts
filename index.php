
<?php
$pageTitle = 'Home';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
?>

<main class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>

    <section class="hero">
        <p class="eyebrow">Welcome to Ayantrix</p>
        <h1>Build Skills. Create Your Future.</h1>
        <p>Explore practical training and career-focused learning.</p>
        <a class="button" href="services.php">Explore Services</a>
    </section>

    <section class="content-grid">
        <article class="panel">
            <h2>Learn by Doing</h2>
            <p>Improve your skills through practical projects.</p>
        </article>
        <article class="panel">
            <h2>Get Support</h2>
            <p>Get guidance throughout your learning journey.</p>
        </article>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
