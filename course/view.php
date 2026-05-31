<?php
require_once __DIR__ . "/../config/app.php";
require_login();

$course_id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("
  SELECT c.*, u.full_name AS instructor_name
  FROM courses c
  JOIN users u ON u.id = c.instructor_id
  WHERE c.id = ?
");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if (!$course) {
  echo "Course not found";
  exit;
}

$enrolled = false;
if (current_user()['role'] === 'student') {
  $check = $conn->prepare("
    SELECT 1 FROM enrollments
    WHERE user_id = ? AND course_id = ?
  ");
  $check->bind_param("ii", current_user()['id'], $course_id);
  $check->execute();
  $enrolled = $check->get_result()->num_rows > 0;
}

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<main class="max-w-3xl mx-auto px-6 py-10">
  <h1 class="text-3xl font-bold mb-2">
    <?= htmlspecialchars($course['title']) ?>
  </h1>

  <p class="text-gray-500 mb-4">
    Instructor: <?= htmlspecialchars($course['instructor_name']) ?>
  </p>

  <p class="mb-6">
    <?= htmlspecialchars($course['description']) ?>
  </p>

  <?php if (current_user()['role'] === 'student'): ?>
    <?php if ($enrolled): ?>
     <a href="<?= BASE_URL ?>/course/lessons.php?id=<?= $course_id ?>"
   class="bg-green-600 text-white px-4 py-2 rounded">
   Start Learning →
</a>

    <?php else: ?>
      <form method="POST" action="enroll.php">
        <input type="hidden" name="course_id" value="<?= $course_id ?>">
        <button class="bg-primary text-white px-6 py-2 rounded">
          Enroll Now
        </button>
      </form>
    <?php endif; ?>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
