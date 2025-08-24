<?php
// Direct DB connection
$servername = "sql206.infinityfree.com";
$username   = "if0_39536227";
$password   = "WhyDCKKGVi";
$database   = "if0_39536227_Modmenu";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("❌ DB connection failed: " . $conn->connect_error);
}

$msg = "";

// Handle delete
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM mods WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $msg = "✅ Post deleted successfully!";
}

// Fetch posts
$result = $conn->query("SELECT * FROM mods ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Posts</title>
  <style>
    /* Page Base */
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      color: #fff;
      background: url('missyou.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }

    /* Title */
    .page-title {
      font-size: 2rem;
      margin: 20px 0;
      color: #00fff7;
      text-shadow: 0 0 15px #00fff7, 0 0 30px #00e6ff, 0 0 50px #00bfff;
    }

    /* Container */
    .container {
      background: rgba(15, 15, 15, 0.25); /* 🔥 transparent */
      border-radius: 15px;
      padding: 20px;
      width: 80%;
      max-width: 900px;
      box-shadow: 0 0 25px rgba(0, 255, 247, 0.6),
                  0 0 40px rgba(0, 200, 255, 0.4),
                  inset 0 0 20px rgba(0, 255, 247, 0.3);
      backdrop-filter: blur(10px); /* glassy effect */
      overflow-y: auto;
      max-height: 75vh;
    }

    .post {
      border-bottom: 1px solid rgba(0, 255, 247, 0.25);
      padding: 15px 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: 0.2s ease;
    }

    .post:hover {
      transform: translateX(6px);
      box-shadow: 0 0 20px rgba(0, 255, 247, 0.4);
    }

    .post-title {
      font-size: 1.1rem;
      color: #00fff7;
      text-shadow: 0 0 10px #00fff7;
    }

    .delete-btn {
      background: rgba(0, 255, 247, 0.05);
      border: 1px solid #00fff7;
      border-radius: 8px;
      padding: 6px 12px;
      color: #00fff7;
      cursor: pointer;
      font-weight: bold;
      text-shadow: 0 0 8px #00fff7;
      transition: 0.25s;
    }

    .delete-btn:hover {
      background: #00fff7;
      color: #111;
      box-shadow: 0 0 20px #00fff7, 0 0 35px #00e6ff;
    }

    .success {
      margin: 15px 0;
      text-align: center;
      color: #0f0;
      font-weight: bold;
      text-shadow: 0 0 12px #0f0, 0 0 25px #00ff99;
    }
  </style>
</head>
<body>
  <h1 class="page-title">🗑️ Delete Posts</h1>

  <div class="container">
    <?php if (!empty($msg)) echo "<p class='success'>$msg</p>"; ?>

    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="post">
          <span class="post-title"><?php echo htmlspecialchars($row['name']); ?> (v<?php echo htmlspecialchars($row['version']); ?>)</span>
          <form method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this post?');">
            <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
            <button type="submit" class="delete-btn">Delete</button>
          </form>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="success">⚠️ No posts available</p>
    <?php endif; ?>
  </div>
</body>
</html>
