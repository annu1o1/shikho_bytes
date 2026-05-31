<?php
require_once __DIR__ . "/../config/app.php";
require_role('instructor');

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<main class="max-w-3xl mx-auto px-6 py-10">
  <h1 class="text-2xl font-bold mb-6">Create New Course</h1>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
      <?= $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="store.php" class="space-y-4">
    <input required type="text" name="title" placeholder="Course Title"
      class="w-full border px-4 py-2 rounded">

    <textarea name="description" placeholder="Course Description"
      class="w-full border px-4 py-2 rounded"></textarea>

    <input type="text" name="category" placeholder="Category (e.g. Web, AI)"
      class="w-full border px-4 py-2 rounded">

    <select name="level" class="w-full border px-4 py-2 rounded">
      <option value="beginner">Beginner</option>
      <option value="intermediate">Intermediate</option>
      <option value="advanced">Advanced</option>
    </select>

    <button class="bg-primary text-white px-6 py-2 rounded">
      Create Course
    </button>
  </form>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
