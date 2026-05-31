<?php
require_once __DIR__ . "/../config/app.php";
require_role('instructor');

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";

// Fetch instructor courses
$stmt = $conn->prepare("
  SELECT * FROM courses
  WHERE instructor_id = ?
  ORDER BY created_at DESC
");
$stmt->bind_param("i", current_user()['id']);
$stmt->execute();
$courses = $stmt->get_result();
?>

<main class="max-w-7xl mx-auto px-6 py-10">
  <!-- Header Section -->
  <div class="flex justify-between items-center mb-10">
    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Instructor Dashboard</h1>
    <a href="<?= BASE_URL ?>/course/create.php"
       class="bg-primary text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-primary/30 hover:-translate-y-1 transition-all">
       + Create New Course
    </a>
  </div>

  <?php if ($courses->num_rows === 0): ?>
    <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl p-12 text-center">
      <p class="text-gray-500 text-lg">You haven’t created any courses yet. Start sharing your knowledge!</p>
    </div>
  <?php else: ?>
    <div class="grid md:grid-cols-3 gap-8">
      <?php while ($course = $courses->fetch_assoc()): ?>
        <div class="group bg-white rounded-3xl shadow-md hover:shadow-2xl transition-all border border-gray-100 flex flex-col overflow-hidden">
          <!-- Colorful top accent -->
          <div class="h-3 bg-gradient-to-r from-primary to-purple-600"></div>
          
          <div class="p-6 flex flex-col h-full">
            <h3 class="font-black text-gray-900 text-xl mb-3 group-hover:text-primary transition-colors">
              <?= htmlspecialchars($course['title']) ?>
            </h3>
            
            <p class="text-gray-500 text-sm mb-8 flex-grow leading-relaxed line-clamp-3">
              <?= htmlspecialchars($course['description']) ?>
            </p>
            
            <div class="pt-4 border-t border-gray-50">
              <a href="<?= BASE_URL ?>/course/manage.php?id=<?= $course['id'] ?>"
                 class="inline-flex items-center text-primary font-black uppercase text-xs tracking-widest hover:gap-2 transition-all">
                 Manage Course <span class="ml-1">→</span>
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>