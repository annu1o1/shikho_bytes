<?php
require_once __DIR__ . "/../config/app.php";
require_role('student');

$lesson_id = (int)($_POST['lesson_id'] ?? 0);
$user_id = (int)current_user()['id'];

if ($lesson_id <= 0) {
  redirect("/student/dashboard.php");
}

// Fetch lesson
$stmt = $conn->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->bind_param("i", $lesson_id);
$stmt->execute();
$lesson = $stmt->get_result()->fetch_assoc();

if (!$lesson) {
  redirect("/student/dashboard.php");
}

$course_id = (int)$lesson['course_id'];
$xp = (int)$lesson['xp_value'];

// Mark completed (ignore if already completed)
$insert = $conn->prepare("
  INSERT IGNORE INTO lesson_progress (user_id, lesson_id)
  VALUES (?, ?)
");
$insert->bind_param("ii", $user_id, $lesson_id);
$insert->execute();

// Add XP log only if it was newly inserted
// If already completed, affected_rows will be 0, so no double XP
if ($insert->affected_rows > 0) {
  $xp_stmt = $conn->prepare("
    INSERT INTO xp_logs (user_id, amount, reason)
    VALUES (?, ?, 'Lesson completed')
  ");
  $xp_stmt->bind_param("ii", $user_id, $xp);
  $xp_stmt->execute();
}

// --- STREAK LOGIC ---
$today = date('Y-m-d');

$streak_stmt = $conn->prepare("SELECT * FROM streaks WHERE user_id = ?");
$streak_stmt->bind_param("i", $user_id);
$streak_stmt->execute();
$streak_row = $streak_stmt->get_result()->fetch_assoc();

$current_streak = 0;

if (!$streak_row) {
  $create = $conn->prepare("
    INSERT INTO streaks (user_id, current_streak, last_activity_date)
    VALUES (?, 1, ?)
  ");
  $create->bind_param("is", $user_id, $today);
  $create->execute();
  $current_streak = 1;
} else {
  $last = $streak_row['last_activity_date'];

  if ($last === $today) {
    $current_streak = (int)$streak_row['current_streak'];
  } elseif ($last === date('Y-m-d', strtotime('-1 day'))) {
    $update = $conn->prepare("
      UPDATE streaks
      SET current_streak = current_streak + 1,
          last_activity_date = ?
      WHERE user_id = ?
    ");
    $update->bind_param("si", $today, $user_id);
    $update->execute();

    $current_streak = (int)$streak_row['current_streak'] + 1;
  } else {
    $reset = $conn->prepare("
      UPDATE streaks
      SET current_streak = 1,
          last_activity_date = ?
      WHERE user_id = ?
    ");
    $reset->bind_param("si", $today, $user_id);
    $reset->execute();

    $current_streak = 1;
  }
}

// --- BADGE CHECKS ---

// Total XP
$xp_sum_stmt = $conn->prepare("
  SELECT COALESCE(SUM(amount),0) AS total_xp
  FROM xp_logs
  WHERE user_id = ?
");
$xp_sum_stmt->bind_param("i", $user_id);
$xp_sum_stmt->execute();
$total_xp = (int)($xp_sum_stmt->get_result()->fetch_assoc()['total_xp'] ?? 0);

// First lesson badge (always safe to attempt)
$conn->query("
  INSERT IGNORE INTO user_badges (user_id, badge_id)
  SELECT $user_id, id FROM badges WHERE code = 'FIRST_LESSON'
");

// 100 XP badge
if ($total_xp >= 100) {
  $conn->query("
    INSERT IGNORE INTO user_badges (user_id, badge_id)
    SELECT $user_id, id FROM badges WHERE code = 'XP_100'
  ");
}

// 3-day streak badge
if ($current_streak >= 3) {
  $conn->query("
    INSERT IGNORE INTO user_badges (user_id, badge_id)
    SELECT $user_id, id FROM badges WHERE code = 'STREAK_3'
  ");
}

redirect("/course/lessons.php?id=" . $course_id);
