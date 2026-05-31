<?php
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";
?>

<div class="max-w-md mx-auto mt-16 bg-white p-8 rounded-xl shadow">
  <h2 class="text-2xl font-bold mb-6 text-center">Create Account</h2>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
      <?= $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="register_action.php" class="space-y-4">
    <input required type="text" name="full_name" placeholder="Full Name"
      class="w-full border px-4 py-2 rounded">

    <input required type="email" name="email" placeholder="Email"
      class="w-full border px-4 py-2 rounded">

    <input required type="password" name="password" placeholder="Password"
      class="w-full border px-4 py-2 rounded">

    <select name="role" class="w-full border px-4 py-2 rounded">
      <option value="student">Student</option>
      <option value="instructor">Instructor</option>
    </select>

    <button class="w-full bg-primary text-white py-2 rounded">
      Register
    </button>
  </form>
</div>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>
