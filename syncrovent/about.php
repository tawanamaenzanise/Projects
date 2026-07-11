<?php
// Include the database connection file
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Syncrovent - About Us</title>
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
        <li><a href="about.php" class="active">About Us</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
      </ul>
    </nav>
  </header>
  <main>
    <section class="about-us">
      <h1>About Syncrovent</h1>
      <p>Syncrovent is your ultimate platform for event discovery and management. Our goal is to connect people with exciting events while simplifying the process of organizing them.</p>
      
      <h2>Our Purpose</h2>
      <p>We aim to make event management accessible, efficient, and fun for everyone—whether you're an attendee or an organizer.</p>
      
      <h2>Our Mission</h2>
      <p>At Syncrovent, we strive to empower individuals and organizations by offering tools to create seamless event experiences. We envision a world where discovering and hosting events is easy and enjoyable.</p>
      
      <h2>Why Choose Us?</h2>
      <ul>
        <li>Effortless event discovery and planning.</li>
        <li>Secure and reliable platform.</li>
        <li>Personalized user experience.</li>
      </ul>
    </section>
  </main>
  <footer>
    <p>&copy; 2025 Syncrovent. All Rights Reserved.</p>
  </footer>
</body>
</html>
<?php
// Close the database connection
$conn->close();
?>
