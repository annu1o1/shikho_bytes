<?php
require_once __DIR__ . "/../config/app.php";
require_role('student');

$course_id = (int)($_POST['course_id'] ?? 0);

$stmt = $conn->prepare("
  INSERT IGNORE INTO enrollments (user_id, course_id)
  VALUES (?, ?)
");
$stmt->bind_param("ii", current_user()['id'], $course_id);
$stmt->execute();

redirect("/student/dashboard.php");
