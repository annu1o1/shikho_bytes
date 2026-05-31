<?php
require_once __DIR__ . "/../config/app.php";
require_role('instructor');

$course_id = (int)$_POST['course_id'];
$title = trim($_POST['title']);
$content = trim($_POST['content']);
$position = (int)($_POST['position'] ?? 1);
$xp = (int)($_POST['xp_value'] ?? 10);

// ---- VIDEO UPLOAD HANDLING ----
$video_path = null;

if (!empty($_FILES['video']['name'])) {
  $allowed = ['mp4', 'webm', 'ogg'];
  $ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));

  if (!in_array($ext, $allowed)) {
    $_SESSION['error'] = "Invalid video format";
    redirect("/course/add_lesson.php?course_id=" . $course_id);
  }

  if ($_FILES['video']['size'] > 50 * 1024 * 1024) {
    $_SESSION['error'] = "Video too large (max 50MB)";
    redirect("/course/add_lesson.php?course_id=" . $course_id);
  }

  $filename = uniqid("lesson_", true) . "." . $ext;
  $target = __DIR__ . "/../storage/videos/" . $filename;

  if (!move_uploaded_file($_FILES['video']['tmp_name'], $target)) {
    $_SESSION['error'] = "Video upload failed";
    redirect("/course/add_lesson.php?course_id=" . $course_id);
  }

  $video_path = "storage/videos/" . $filename;
}

// ---- SAVE LESSON ----
$stmt = $conn->prepare("
  INSERT INTO lessons
  (course_id, title, content, video_url, position, xp_value)
  VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
  "isssii",
  $course_id,
  $title,
  $content,
  $video_path,
  $position,
  $xp
);

$stmt->execute();

redirect("/course/manage.php?id=" . $course_id);
