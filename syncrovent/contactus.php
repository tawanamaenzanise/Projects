<?php
include 'connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Syncrovent - Contact Us</title>
  <link rel="stylesheet" href="Styles.css">
</head>
<body>
  <header>
    <nav>
      <div class="logo">Syncrovent</div>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="discover.php">Discover Events</a></li>
        <li><a href="organise.php">Organise Events</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
      </ul>
    </nav>
  </header>
  <main>
    <section class="contact-us">
      <h1>Contact Us</h1>
      <?php
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $name = mysqli_real_escape_string($conn, $_POST['name']);
          $email = mysqli_real_escape_string($conn, $_POST['email']);
          $message = mysqli_real_escape_string($conn, $_POST['message']);

          $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";

          if ($conn->query($sql) === TRUE) {
              echo "<p class='success-msg'>Your message has been sent successfully!</p>";
          } else {
              echo "<p class='error-msg'>Error: " . $sql . "<br>" . $conn->error . "</p>";
          }
      }
      ?>
      <form action="" method="POST">
        <label for="name">Your Name</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Your Email</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Your Message</label>
        <textarea id="message" name="message" required></textarea>

        <button type="submit" class="submit-btn">Send Message</button>
      </form>
    </section>

    <!-- Additional Contact Information Section -->
    <section class="contact-info">
      <h2>Get in Touch</h2>
      <p>If you have any questions or need assistance, feel free to reach out to us. We're here to help!</p>
      
      <ul>
        <li><strong>Email:</strong> <a href="mailto:support@syncrovent.com">support@syncrovent.com</a></li>
        <li><strong>Phone:</strong> +1 (555) 123-4567</li>
        <li><strong>Address:</strong> 123 Syncrovent Lane, Suite 45, Cityville, 12345</li>
      </ul>
    </section>
  </main>
  <footer>
    <p>&copy; 2025 Syncrovent. All Rights Reserved.</p>
  </footer>
</body>
</html>
