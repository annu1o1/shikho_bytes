<?php
require_once __DIR__ . "/../config/app.php";
require_login();

// Ensure storage directory exists
$storageDir = __DIR__ . "/../storage/reels/";
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0777, true);
}

// Check video existence
if (
    !isset($_FILES['video']) ||
    $_FILES['video']['error'] !== UPLOAD_ERR_OK ||
    empty($_FILES['video']['name'])
) {
    $_SESSION['error'] = "Video file is required";
    redirect("/reels/upload.php");
}

// Validate extension
$allowedExtensions = ['mp4', 'webm'];
$ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExtensions)) {
    $_SESSION['error'] = "Only MP4 or WebM videos are allowed";
    redirect("/reels/upload.php");
}

// Validate file size (30MB max)
if ($_FILES['video']['size'] > 30 * 1024 * 1024) {
    $_SESSION['error'] = "Maximum allowed size is 30MB";
    redirect("/reels/upload.php");
}

// Generate safe filename
$filename = uniqid("reel_", true) . "." . $ext;
$targetPath = $storageDir . $filename;

// Move uploaded file
if (!move_uploaded_file($_FILES['video']['tmp_name'], $targetPath)) {
    $_SESSION['error'] = "Video upload failed. Try again.";
    redirect("/reels/upload.php");
}

// Caption (optional)
$caption = trim($_POST['caption'] ?? '');

// Save to database
$stmt = $conn->prepare("
    INSERT INTO skill_reels (user_id, caption, video_url)
    VALUES (?, ?, ?)
");

$user_id = (int) current_user()['id'];
$video_url = "storage/reels/" . $filename;

$stmt->bind_param("iss", $user_id, $caption, $video_url);
$stmt->execute();

// Redirect to feed
redirect("/reels/feed.php");
