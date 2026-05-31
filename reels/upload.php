<?php
require_once __DIR__ . "/../config/app.php";
require_login();

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<main class="max-w-xl mx-auto px-6 py-10">
  <h1 class="text-2xl font-bold mb-6">Upload Skill Reel</h1>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
      <?= $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
  <?php endif; ?>

  <form method="POST"
        action="store.php"
        enctype="multipart/form-data"
        class="space-y-4">

    <textarea name="caption"
      placeholder="What skill are you showcasing?"
      class="w-full border px-4 py-2 rounded"></textarea>

    <input required type="file"
      name="video"
      accept="video/mp4,video/webm"
      class="w-full border px-3 py-2 rounded">

    <button class="bg-primary text-white px-6 py-2 rounded">
      Upload Reel
    </button>
  </form>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
