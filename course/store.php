<?php
require_once __DIR__ . "/../config/app.php";
require_role('instructor');

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? '');
$level = $_POST['level'] ?? 'beginner';

if (!$title) {
    $_SESSION['error'] = "Course title is required";
    redirect("/course/create.php");
}

$stmt = $conn->prepare("
  INSERT INTO courses (instructor_id, title, description, category, level)
  VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param(
  "issss",
  current_user()['id'],
  $title,
  $description,
  $category,
  $level
);
$stmt->execute();

redirect("/instructor/dashboard.php");
