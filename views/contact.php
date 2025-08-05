<?php if (isset($_GET['success'])): ?>
  <p style="color: green;">Message sent successfully!</p>
<?php endif; ?>

<form action="/contact-form-mvc/controllers/ContactController.php" method="POST">
  <input type="text" name="name" placeholder="Your Name" required><br>
  <input type="email" name="email" placeholder="Your Email" required><br>
  <textarea name="message" placeholder="Your Message" required></textarea><br>
  <button type="submit">Send</button>
</form>
<?php