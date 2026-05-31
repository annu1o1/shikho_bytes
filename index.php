<?php
require_once __DIR__ . "/config/app.php";
require_once __DIR__ . "/partials/head.php";
require_once __DIR__ . "/partials/navbar.php";
?>

<main class="max-w-7xl mx-auto px-6 py-16 grid lg:grid-cols-2 gap-10 items-center">
  
  <!-- Text Section -->
  <div>
    <h1 class="text-5xl font-black text-gray-900 mb-6 leading-tight">
      <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-blue-600">
        Implementation of a Social Micro-Learning Platform
      </span>
    </h1>
    <p class="text-gray-600 text-lg mb-8">
      Learn in minutes, build streaks, earn XP and grow faster with Shikho-Bytes.
    </p>
    <a href="<?= BASE_URL ?>/auth/register.php"
       class="inline-block bg-primary text-white px-8 py-4 rounded-xl font-bold shadow-xl shadow-primary/20 hover:opacity-90 transition-all">
       Get Started Free
    </a>
  </div>

  <!-- Image Section -->
  <div class="hidden lg:block">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=800" 
         alt="Learning Platform" 
         class="rounded-3xl shadow-2xl ring-8 ring-gray-50">
  </div>

</main>

<?php require_once __DIR__ . "/partials/footer.php"; ?>