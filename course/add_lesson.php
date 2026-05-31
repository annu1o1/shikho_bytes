<?php
require_once __DIR__ . "/../config/app.php";
require_role('instructor');

$course_id = (int)($_GET['course_id'] ?? 0);

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<main class="max-w-3xl mx-auto px-6 py-10">
  <h1 class="text-2xl font-bold mb-6">Add Lesson</h1>

  <form method="POST"
        action="store_lesson.php"
        enctype="multipart/form-data"
        class="space-y-4">

    <input type="hidden" name="course_id" value="<?= $course_id ?>">

    <input required type="text" name="title"
      placeholder="Lesson Title"
      class="w-full border px-4 py-2 rounded">

    <textarea name="content"
      placeholder="Lesson Text Content (optional)"
      class="w-full border px-4 py-2 rounded"></textarea>

    <!-- VIDEO UPLOAD -->
    <div>
      <label class="block text-sm font-medium mb-1">
        Lesson Video (MP4 recommended)
      </label>
      <input type="file"
             name="video"
             accept="video/mp4,video/webm,video/ogg"
             class="w-full border px-3 py-2 rounded">
      <p class="text-xs text-gray-500 mt-1">
        Max 50MB · Short skill videos recommended
      </p>
    </div>

    <input type="number" name="position"
      placeholder="Lesson Order (1,2,3)"
      class="w-full border px-4 py-2 rounded">

    <input type="number" name="xp_value"
      value="10"
      class="w-full border px-4 py-2 rounded">

    <button class="bg-primary text-white px-6 py-2 rounded">
      Save Lesson
    </button>
  </form>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
