<?php
require_once __DIR__ . "/../config/app.php";
require_login();

$reels = $conn->query("
  SELECT r.*, u.full_name, u.role
  FROM skill_reels r
  JOIN users u ON u.id = r.user_id
  ORDER BY r.created_at DESC
");

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<style>
.reel {
  height: 85vh;
}
</style>

<main class="max-w-md mx-auto py-6">
  <div class="text-center mb-4">
    <a href="<?= BASE_URL ?>/reels/upload.php"
       class="bg-primary text-white px-4 py-2 rounded">
      + Upload Skill Reel
    </a>
  </div>

  <?php while ($r = $reels->fetch_assoc()): ?>
    <div class="reel mb-10 bg-black rounded overflow-hidden shadow">

      <video controls
             class="w-full h-full object-cover">
        <source src="<?= BASE_URL ?>/<?= $r['video_url'] ?>" type="video/mp4">
      </video>

      <div class="bg-white p-3">
        <p class="text-sm font-semibold">
          <?= htmlspecialchars($r['full_name']) ?>
          <span class="text-xs text-gray-500">
            (<?= $r['role'] ?>)
          </span>
        </p>

        <?php if ($r['caption']): ?>
          <p class="text-sm text-gray-700 mt-1">
            <?= htmlspecialchars($r['caption']) ?>
          </p>
        <?php endif; ?>
      </div>
    </div>
  <?php endwhile; ?>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
