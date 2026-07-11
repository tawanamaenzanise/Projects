<?php
// Include the database connection
include('includes/connect.php');

// Fetch events from the database 
$sql = "SELECT event_title, event_date, event_description FROM events";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Syncrovent - Home</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <nav>
      <div class="logo">Syncrovent</div>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="organise.php">Organise Events</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
        <li><a href="about.php">About Us</a></li>
      </ul>
    </nav>
  </header>
  
  <main>
    <section class="hero">
      <h1>Welcome to Syncrovent</h1>
      <p>Your platform for organizing and discovering events!</p>
    </section>
    
    <section class="events">
      <h2>Upcoming Events</h2>
      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<div class='event'>
                        <h3>" . $row['event_title'] . "</h3>
                        <p>" . $row['event_description'] . "</p>
                        <p><strong>Date:</strong> " . $row['event_date'] . "</p>
                    </div>";
          }
      } else {
          echo "<p>No upcoming events found.</p>";
      }
      ?>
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
