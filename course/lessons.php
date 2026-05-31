<?php
require_once __DIR__ . "/../config/app.php";
require_role('student');

$course_id = (int)($_GET['id'] ?? 0);

// Check enrollment
$check = $conn->prepare("
  SELECT 1 FROM enrollments
  WHERE user_id = ? AND course_id = ?
");
$check->bind_param("ii", current_user()['id'], $course_id);
$check->execute();

if ($check->get_result()->num_rows === 0) {
  echo "You are not enrolled in this course.";
  exit;
}

// Fetch course
$cstmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$cstmt->bind_param("i", $course_id);
$cstmt->execute();
$course = $cstmt->get_result()->fetch_assoc();

// Fetch lessons + completion
$stmt = $conn->prepare("
  SELECT l.*, lp.completed_at
  FROM lessons l
  LEFT JOIN lesson_progress lp
    ON lp.lesson_id = l.id
    AND lp.user_id = ?
  WHERE l.course_id = ?
  ORDER BY l.position ASC
");
$stmt->bind_param("ii", current_user()['id'], $course_id);
$stmt->execute();
$lessons = $stmt->get_result();

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<main class="max-w-4xl mx-auto px-6 py-10">
  <h1 class="text-3xl font-bold mb-6">
    <?= htmlspecialchars($course['title']) ?>
  </h1>

  <?php while ($lesson = $lessons->fetch_assoc()): ?>
    <div class="bg-white shadow p-4 rounded mb-4">
      <div class="flex justify-between items-center">
        <h3 class="font-semibold">
          <?= $lesson['position'] ?>. <?= htmlspecialchars($lesson['title']) ?>
        </h3>

        <?php if ($lesson['completed_at']): ?>
          <span class="text-green-600 text-sm">Completed ✔</span>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/course/lesson.php?id=<?= $lesson['id'] ?>"
             class="text-primary text-sm">
             Start →
          </a>
        <?php endif; ?>
      </div>
    </div>
  <?php endwhile; ?>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
