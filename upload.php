<?php
// Database connection
$host = "sql206.infinityfree.com";
$user = "if0_39537344";
$pass = "tqNH8M01IQ9u";
$dbname = "if0_39537344_Dakogtiyan";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Invalid request. POST required.");
}

// Validate required fields
$required = ['title', 'description', 'features', 'download_link'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        http_response_code(400);
        die("Missing required field: $field");
    }
}

// Sanitize inputs
$title = trim($_POST['title']);
$description = trim($_POST['description']);
$features = trim($_POST['features']);
$download_link = trim($_POST['download_link']);
$youtube_link = isset($_POST['youtube_link']) ? trim($_POST['youtube_link']) : "";

// File upload handling
$target_dir = __DIR__ . "/uploads/";
if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

$imagePath = "uploads/default.png"; // default image

if (isset($_FILES["mod_image"]) && $_FILES["mod_image"]["error"] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES["mod_image"]["tmp_name"];
    $fileName = basename($_FILES["mod_image"]["name"]);
    $fileSize = $_FILES["mod_image"]["size"];
    $fileType = mime_content_type($fileTmpPath);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExt = ['jpg','jpeg','png','gif'];
    $allowedMime = ['image/jpeg','image/png','image/gif'];
    $maxSize = 2 * 1024 * 1024; // 2MB max

    if (!in_array($fileExt, $allowedExt) || !in_array($fileType, $allowedMime)) {
        die("❌ Invalid file type. Only JPG, PNG, GIF allowed.");
    }

    if ($fileSize > $maxSize) {
        die("❌ File too large. Max 2MB.");
    }

    $newFileName = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $fileName);
    $destination = $target_dir . $newFileName;

    if (move_uploaded_file($fileTmpPath, $destination)) {
        chmod($destination, 0644);
        $imagePath = "uploads/" . $newFileName;
    } else {
        die("❌ Failed to move uploaded file.");
    }
}

// Insert into database (safe prepared statement)
$stmt = $conn->prepare("INSERT INTO mods (title, description, features, download_link, youtube_link, image) 
                        VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    die("❌ Prepare failed: " . $conn->error);
}

$stmt->bind_param("ssssss", $title, $description, $features, $download_link, $youtube_link, $imagePath);

if ($stmt->execute()) {
    echo "✅ Mod uploaded successfully. <a href='index.html'>Go back</a>";
} else {
    echo "❌ Database error: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>
