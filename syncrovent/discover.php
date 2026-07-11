<?php
// Include the database connection file
include 'connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Syncrovent - Discover Events</title>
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
    <section class="discover-events">
      <h1>Discover Events</h1>
      <div class="search-section">
        <input type="text" placeholder="Search for events" class="search-bar">
        <button class="search-btn">Search</button>
      </div>
      <div class="event-list">
        <?php
        // Example: Fetch events dynamically from the database (placeholder code)
        // Uncomment and modify the following code once your database is populated with events
        /*
        $query = "SELECT title, description FROM events";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<div class='event-card'>";
            echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
            echo "<p>" . htmlspecialchars($row['description']) . "</p>";
            echo "<a href='#'>Learn More</a>";
            echo "</div>";
          }
        } else {
          echo "<p>No events available at the moment.</p>";
        }
        */
        ?>

        <!-- Static placeholders for events -->
        <div class="event-card">
          <h3>Birmingham Music Festival</h3>
          <p>The festival features various artists and genres, providing something for everyone, from rock and electronic to hip-hop and indie. The atmosphere will be vibrant, with large crowds, colorful stages, and a sense of community. Expect food trucks, merchandise booths, and interactive activities. The event will also offer art installations, dance areas, and opportunities to socialize, creating a memorable celebration of music, creativity, and culture.</p>
          <a href="#">Learn More</a>
        </div>
        <div class="event-card">
          <h3>DJ MB Houseparty</h3>
          <p> Expect a vibrant atmosphere with  DJ MB spinning the latest house beats, creating an electrifying vibe that gets everyone moving. The house will be filled with colorful lighting, a packed dance floor, and people enjoying the rhythm of the music. Whether it's an underground vibe or a more lavish setup, you can count on high-quality sound systems and an exciting crowd. Drinks, snacks, and casual conversation will flow as MBJ keeps the party going into the early hours of the morning. It's all about good vibes, great tunes, and unforgettable memories.</p>
          <a href="#">Learn More</a>
        </div>
        <div class="event-card">
          <h3>Food and Wine festival</h3>
          <p> xEpect a sensory experience that combines delicious culinary creations with carefully curated wines. The event features a variety of food vendors, top chefs, and restaurants offering tastings of gourmet dishes, street food, and regional specialties. In addition to the food, wine tastings and pairings are a central element, with opportunities to sample fine wines from around the world and learn from sommeliers and wine experts. Expect cooking demonstrations, live entertainment, and possibly even workshops on food and wine pairing. The atmosphere will be relaxed yet celebratory, making it an ideal setting for foodies and wine enthusiasts to indulge, learn, and socialize.</p>
          <a href="#">Learn More</a>
        </div>
      </div>
    </section>
  </main>
  <footer>
    <p>&copy; 2025 Syncrovent. All Rights Reserved.</p>
  </footer>
</body>
</html>
