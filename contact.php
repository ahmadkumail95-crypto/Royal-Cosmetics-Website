<?php include('includes/header.php'); ?>

<h2>Contact Us</h2>
<p>We’d love to hear from you! Please fill out the form below:</p>

<form action="contact.php" method="POST" class="contact-form">
    <label>Your Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Your Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Your Message</label><br>
    <textarea name="message" rows="5" required></textarea><br><br>

    <button type="submit" name="submit">Send Message</button>
</form>

<?php
if (isset($_POST['submit'])) {
    echo "<p style='color: green;'>Thank you, 
    {$_POST['name']}. We’ll get back to you soon!</p>";
}
?>

<?php include('includes/footer.php'); ?>
