<?php
require_once __DIR__ . "/../config/app.php";
require_login();

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";

$result = $conn->query("
  SELECT c.*, u.full_name AS instructor_name
  FROM courses c
  JOIN users u ON u.id = c.instructor_id
  WHERE c.is_published = 1
  ORDER BY c.created_at DESC
");
?>

<main class="max-w-7xl mx-auto px-6 py-10">
  <h1 class="text-3xl font-bold mb-6">Available Courses</h1>

  <?php if ($result->num_rows === 0): ?>
    <p class="text-gray-600">No courses available yet.</p>
  <?php else: ?>
    <div class="grid md:grid-cols-3 gap-6">
      <?php while ($course = $result->fetch_assoc()): ?>
        <div class="bg-white shadow rounded p-4">
          <h3 class="font-semibold text-lg mb-1">
            <?= htmlspecialchars($course['title']) ?>
          </h3>

          <p class="text-sm text-gray-500 mb-2">
            By <?= htmlspecialchars($course['instructor_name']) ?>
          </p>

          <p class="text-sm text-gray-600 mb-3">
            <?= htmlspecialchars($course['description']) ?>
          </p>

          <a href="<?= BASE_URL ?>/course/view.php?id=<?= $course['id'] ?>"
             class="text-primary font-medium">
             View Course →
          </a>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
