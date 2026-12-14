
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Enquiry Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="container">
    <h1>Service Enquiry Form</h1>
    <p>Please fill in the details to enquire about our services.</p>

    <form action="" method="post">

        <label for="name">Full Name *</label>
        <input type="text" id="name" name="name"
               autocomplete="name"
               required maxlength="100">

        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email"
               autocomplete="email"
               required>

        <label for="phone">Phone Number *</label>
        <input type="tel" id="phone" name="phone"
               autocomplete="tel"
               pattern="[0-9+() -]{7,20}"
               title="Enter a valid phone number"
               required>

        <label for="service">Select Service *</label>
        <select id="service" name="service" required>
            <option value="">Choose a service</option>
            <option value="Web Development">Web Development</option>
            <option value="Web Design">Web Design</option>
            <option value="Digital Marketing">Digital Marketing</option>
            <option value="Other">Other</option>
        </select>

        <label for="date">Preferred Date *</label>
        <input type="date" id="date" name="date" required>

        <label for="time">Preferred Time *</label>
        <input type="time" id="time" name="time" required>

        <label for="notes">Additional Notes</label>
        <textarea id="notes" name="notes"
                  rows="5" maxlength="1000"
                  aria-describedby="notes-help"></textarea>
        <small id="notes-help">
            Maximum 1000 characters.
        </small>

        <button type="submit">Submit Enquiry</button>

    </form>
</main>

<script src="validation.js" defer></script>
</body>
</html>
