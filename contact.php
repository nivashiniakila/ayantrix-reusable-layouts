
<?php
$pageTitle = 'Contact';
$activePage = 'contact';
require __DIR__ . '/includes/header.php';
?>

<main class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>

    <section class="page-heading">
        <h1>Contact Us</h1>
        <p>Get in touch with our team.</p>
    </section>

    <form class="panel form" method="POST" action="contact.php">

        <label for="name">Your Name</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Your Email</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Your Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button class="button" type="submit">
            Send Message
        </button>

    </form>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
