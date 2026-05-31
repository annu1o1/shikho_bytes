<?php
require_once __DIR__ . "/../config/app.php";
require_role('instructor');

$course_id = (int)($_GET['id'] ?? 0);

// Verify ownership
$stmt = $conn->prepare("
  SELECT * FROM courses
  WHERE id = ? AND instructor_id = ?
");
$stmt->bind_param("ii", $course_id, current_user()['id']);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if (!$course) {
  echo "Course not found or access denied";
  exit;
}

// Fetch lessons
$lessons = $conn->prepare("
  SELECT * FROM lessons
  WHERE course_id = ?
  ORDER BY position ASC
");
$lessons->bind_param("i", $course_id);
$lessons->execute();
$lesson_list = $lessons->get_result();

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<main class="max-w-4xl mx-auto px-6 py-10">
  <h1 class="text-2xl font-bold mb-2">
    Manage Course: <?= htmlspecialchars($course['title']) ?>
  </h1>

  <a href="<?= BASE_URL ?>/course/add_lesson.php?course_id=<?= $course_id ?>"
     class="bg-primary text-white px-4 py-2 rounded inline-block mb-6">
    + Add Lesson
  </a>

  <?php if ($lesson_list->num_rows === 0): ?>
    <p class="text-gray-600">No lessons yet.</p>
  <?php else: ?>
    <ul class="space-y-3">
      <?php while ($lesson = $lesson_list->fetch_assoc()): ?>
        <li class="bg-white shadow p-4 rounded">
<strong>
  <?= $lesson['position'] ?>.
  <?= htmlspecialchars($lesson['title']) ?>
</strong>

<?php if ($lesson['video_url']): ?>
  <span class="text-xs text-blue-600 ml-2">
    🎥 Video
  </span>
<?php endif; ?>

          <span class="text-sm text-gray-500 ml-2">
            (<?= $lesson['xp_value'] ?> XP)
          </span>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
