<?php
$user = current_user();
?>
<nav class="bg-white shadow-sm">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

    <!-- Logo -->
    <a href="<?= BASE_URL ?>/index.php"
       class="text-2xl font-bold text-primary">
      Shikho-Bytes
    </a>

    <!-- Navigation -->
    <div class="flex items-center gap-5 text-sm">

      <?php if (!$user): ?>
        <!-- Guest -->
        <a href="<?= BASE_URL ?>/auth/login.php"
           class="text-gray-600 hover:text-primary">
          Login
        </a>

        <a href="<?= BASE_URL ?>/auth/register.php"
           class="bg-primary text-white px-4 py-2 rounded-lg">
          Register
        </a>

      <?php else: ?>
        <!-- Logged user -->
        <span class="text-gray-600">
          Hi, <?= htmlspecialchars($user['full_name']) ?>
        </span>

        <!-- Skill Reels (ALL USERS) -->
        <a href="<?= BASE_URL ?>/reels/feed.php"
           class="hover:text-primary">
          Skill Reels
        </a>

        <?php if ($user['role'] === 'student'): ?>
          <a href="<?= BASE_URL ?>/student/dashboard.php"
             class="hover:text-primary">
            Dashboard
          </a>

          <a href="<?= BASE_URL ?>/course/list.php"
             class="hover:text-primary">
            Courses
          </a>

        <?php elseif ($user['role'] === 'instructor'): ?>
          <a href="<?= BASE_URL ?>/instructor/dashboard.php"
             class="hover:text-primary">
            Instructor
          </a>

          <a href="<?= BASE_URL ?>/course/create.php"
             class="hover:text-primary">
            Create Course
          </a>

        <?php elseif ($user['role'] === 'admin'): ?>
          <a href="<?= BASE_URL ?>/admin/dashboard.php"
             class="hover:text-primary">
            Admin
          </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/auth/logout.php"
           class="text-red-500 hover:underline">
          Logout
        </a>

      <?php endif; ?>

    </div>
  </div>
</nav>
