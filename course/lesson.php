<?php
require_once __DIR__ . "/../config/app.php";
require_role('student');

$lesson_id = (int)($_GET['id'] ?? 0);

// Fetch lesson + course
$stmt = $conn->prepare("
  SELECT l.*, c.id AS course_id
  FROM lessons l
  JOIN courses c ON c.id = l.course_id
  WHERE l.id = ?
");
$stmt->bind_param("i", $lesson_id);
$stmt->execute();
$lesson = $stmt->get_result()->fetch_assoc();

if (!$lesson) {
  echo "Lesson not found";
  exit;
}

// Check enrollment
$check = $conn->prepare("
  SELECT 1 FROM enrollments
  WHERE user_id = ? AND course_id = ?
");
$check->bind_param("ii", current_user()['id'], $lesson['course_id']);
$check->execute();

if ($check->get_result()->num_rows === 0) {
  echo "Not enrolled";
  exit;
}

// Check completion
$done = $conn->prepare("
  SELECT 1 FROM lesson_progress
  WHERE user_id = ? AND lesson_id = ?
");
$done->bind_param("ii", current_user()['id'], $lesson_id);
$done->execute();
$completed = $done->get_result()->num_rows > 0;

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<main class="max-w-3xl mx-auto px-6 py-10">
  <h1 class="text-2xl font-bold mb-4">
    <?= htmlspecialchars($lesson['title']) ?>
  </h1>

 <?php if ($lesson['video_url']): ?>
  <video controls class="w-full rounded mb-6">
    <source src="<?= BASE_URL ?>/<?= $lesson['video_url'] ?>" type="video/mp4">
    Your browser does not support the video tag.
  </video>
<?php endif; ?>

<?php if ($lesson['content']): ?>
  <div class="prose mb-6">
    <?= nl2br(htmlspecialchars($lesson['content'])) ?>
  </div>
<?php endif; ?>


  <?php if (!$completed): ?>
    <form method="POST" action="complete_lesson.php">
      <input type="hidden" name="lesson_id" value="<?= $lesson_id ?>">
      <button class="bg-primary text-white px-6 py-2 rounded">
        Mark as Completed (+<?= $lesson['xp_value'] ?> XP)
      </button>
    </form>
  <?php else: ?>
    <p class="text-green-600 font-semibold">
      Lesson completed ✔
    </p>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
