<?php
require_once __DIR__ . "/../config/app.php";
require_role('student');

require_once __DIR__ . "/../partials/head.php";
require_once __DIR__ . "/../partials/navbar.php";

// Fetch enrolled courses
$stmt = $conn->prepare("
  SELECT c.*
  FROM courses c
  JOIN enrollments e ON e.course_id = c.id
  WHERE e.user_id = ?
  ORDER BY c.created_at DESC
");
$stmt->bind_param("i", current_user()['id']);
$stmt->execute();
$courses = $stmt->get_result();

// Fetch total XP
$xp_q = $conn->prepare("
  SELECT COALESCE(SUM(amount),0) AS total_xp
  FROM xp_logs
  WHERE user_id = ?
");
$xp_q->bind_param("i", current_user()['id']);
$xp_q->execute();
$total_xp = (int)($xp_q->get_result()->fetch_assoc()['total_xp'] ?? 0);

// Fetch streak
$streak_q = $conn->prepare("
  SELECT current_streak FROM streaks WHERE user_id = ?
");
$streak_q->bind_param("i", current_user()['id']);
$streak_q->execute();
$streak_row = $streak_q->get_result()->fetch_assoc();
$current_streak = (int)($streak_row['current_streak'] ?? 0);

// Fetch earned badges
$badges = $conn->query("
  SELECT b.*
  FROM user_badges ub
  JOIN badges b ON b.id = ub.badge_id
  WHERE ub.user_id = " . (int)current_user()['id'] . "
  ORDER BY b.id ASC
");
?>

<main class="max-w-7xl mx-auto px-6 py-10">
  <h1 class="text-3xl font-black text-gray-900 mb-8 tracking-tight">Student Dashboard</h1>

  <!-- XP + Streak Section -->
  <div class="grid md:grid-cols-2 gap-6 mb-10">
    <div class="bg-white border-l-8 border-primary shadow-lg rounded-2xl p-6 transition-all hover:shadow-xl">
      <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Total Experience</h3>
      <p class="text-4xl font-black text-primary">
        <?= $total_xp ?> <span class="text-lg font-bold opacity-50 text-gray-500">XP</span>
      </p>
    </div>

    <div class="bg-white border-l-8 border-orange-500 shadow-lg rounded-2xl p-6 transition-all hover:shadow-xl">
      <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Daily Streak</h3>
      <p class="text-4xl font-black text-orange-500">
        <?= $current_streak ?> <span class="text-2xl ml-1">🔥</span>
      </p>
    </div>
  </div>

  <!-- Achievements Section -->
  <div class="bg-white shadow-xl rounded-2xl p-8 mb-10 border border-gray-100">
    <h3 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-2">
      <span class="text-2xl">🏆</span> Your Achievements
    </h3>

    <?php if ($badges && $badges->num_rows === 0): ?>
      <p class="text-gray-400 italic">No badges earned yet. Start a lesson to earn one!</p>
    <?php else: ?>
      <div class="flex gap-6 flex-wrap">
        <?php while ($b = $badges->fetch_assoc()): ?>
          <div class="group bg-gray-50 hover:bg-white border border-gray-100 hover:border-primary rounded-2xl p-5 text-center w-36 transition-all shadow-sm hover:shadow-md">
            <div class="text-4xl mb-2 transition-transform group-hover:scale-125">
              <?= htmlspecialchars($b['icon']) ?>
            </div>
            <div class="text-[10px] font-black text-gray-500 uppercase tracking-tighter group-hover:text-primary">
              <?= htmlspecialchars($b['name']) ?>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- My Courses Section -->
  <section>
    <h2 class="text-2xl font-black text-gray-900 mb-6">Learning Path</h2>

    <?php if ($courses->num_rows === 0): ?>
      <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-8 text-indigo-700 text-center">
        <p class="mb-4">You haven't started any journeys yet.</p>
        <a href="<?= BASE_URL ?>/course/list.php" class="inline-block bg-indigo-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-indigo-700 transition-colors">
          Find a Course
        </a>
      </div>
    <?php else: ?>
      <div class="grid md:grid-cols-3 gap-8">
        <?php while ($course = $courses->fetch_assoc()): ?>
          <div class="group bg-white rounded-3xl shadow-md hover:shadow-2xl transition-all border border-gray-100 flex flex-col overflow-hidden">
            <div class="h-3 bg-gradient-to-r from-primary to-blue-400"></div>
            <div class="p-6 flex flex-col h-full">
              <h3 class="font-black text-gray-900 text-xl mb-3 group-hover:text-primary transition-colors">
                <?= htmlspecialchars($course['title']) ?>
              </h3>
              <p class="text-gray-500 text-sm mb-8 flex-grow leading-relaxed">
                <?= htmlspecialchars($course['description']) ?>
              </p>
              <a href="<?= BASE_URL ?>/course/view.php?id=<?= (int)$course['id'] ?>"
                 class="w-full text-center bg-gray-50 group-hover:bg-primary text-gray-800 group-hover:text-white font-black py-4 rounded-2xl transition-all border border-gray-100 group-hover:border-primary">
                 Continue Journey
              </a>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </section>
</main>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>