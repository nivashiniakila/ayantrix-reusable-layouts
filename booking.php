
<?php
$pageTitle = 'Booking';
$activePage = 'booking';
require __DIR__ . '/includes/header.php';
?>

<main class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>

    <section class="page-heading">
        <h1>Book a Session</h1>
        <p>Schedule your training or consultation session.</p>
    </section>

    <form class="panel form" method="POST" action="booking.php">

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required>

        <label for="date">Preferred Date</label>
        <input type="date" id="date" name="date" required>

        <label for="topic">Session Type</label>
        <select id="topic" name="topic" required>
            <option value="">Select Session</option>
            <option value="training">Technical Training</option>
            <option value="project">Project Guidance</option>
            <option value="career">Career Guidance</option>
        </select>

        <button class="button" type="submit">
            Book Now
        </button>

    </form>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
