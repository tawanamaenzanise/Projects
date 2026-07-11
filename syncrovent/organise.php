<?php
// Include the database connection
include('includes/connect.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $event_title = $_POST['event-title'];
    $event_date = $_POST['event-date'];
    $event_description = $_POST['event-description'];
    $event_location = $_POST['event-location'];

    // SQL query to insert data into the events table
    $sql = "INSERT INTO events (event_title, event_date, event_description, event_location) 
            VALUES ('$event_title', '$event_date', '$event_description', '$event_location')";

    // Execute the query and check if it was successful
    if ($conn->query($sql) === TRUE) {
        echo "New event created successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Syncrovent - Organise Events</title>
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
    <section class="organise-events">
      <h1>Organise Your Event</h1>
      <form action="organise.php" method="POST">
        <label for="event-title">Event Title</label>
        <input type="text" id="event-title" name="event-title" required>

        <label for="event-date">Event Date</label>
        <input type="date" id="event-date" name="event-date" required>

        <label for="event-description">Event Description</label>
        <textarea id="event-description" name="event-description" required></textarea>

        <label for="event-location">Event Location</label>
        <input type="text" id="event-location" name="event-location" required>

        <button type="submit" class="submit-btn">Create Event</button>
      </form>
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
