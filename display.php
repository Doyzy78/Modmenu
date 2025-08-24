<?php
$servername = "sql300.infinityfree.com";
$username = "if0_39537344";
$password = "tqNH8M01IQ9u";
$dbname = "if0_39537344_Dakogtiyan";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM mods ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Uploaded Mods</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2 class="page-title">Uploaded Mods</h2>
  <div class="mods-container">
  <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div class='mod-card'>";
            echo "<h3 class='mod-title'>" . htmlspecialchars($row['title']) . "</h3>";
            echo "<img src='" . htmlspecialchars($row['image']) . "' alt='Mod Image' class='mod-image'><br><br>";
            echo "<p class='mod-desc'>" . htmlspecialchars($row['description']) . "</p>";
            echo "<strong class='mod-feature-label'>Features:</strong>";
            echo "<p class='mod-features'>" . nl2br(htmlspecialchars($row['features'])) . "</p>";
            echo "<div class='mod-links'>";
            echo "<a href='" . htmlspecialchars($row['download_link']) . "' target='_blank'>⬇ Download</a>";
            if (!empty($row['youtube_link'])) {
                echo " | <a href='" . htmlspecialchars($row['youtube_link']) . "' target='_blank'>▶ YouTube</a>";
            }
            echo "</div>";
            echo "</div>";
        }
    } else {
        echo "<p class='empty-msg'>No mods uploaded yet.</p>";
    }
    $conn->close();
  ?>
  </div>
</body>
</html>
