<?php
require "config.php"; 

$projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");

$education = mysqli_query($conn, "SELECT * FROM education ORDER BY id DESC");

$skills = mysqli_query($conn, "SELECT * FROM skills ORDER BY id DESC");

$about = mysqli_query($conn, "SELECT * FROM about LIMIT 1");
$aboutData = mysqli_fetch_assoc($about);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Resume Website</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900">

<header class="p-4 bg-white shadow flex justify-between items-center">
    <h1 class="text-xl font-bold">My Resume Website</h1>

    <a href="login.php" 
       class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
       Admin Login
    </a>
</header>

<section class="p-6 max-w-4xl mx-auto mt-4">
 <?php if (!empty($aboutData["profile_pic"])): ?>
        <img src="uploads/<?= htmlspecialchars($aboutData["profile_pic"]) ?>"
             class="w-40 h-40 object-cover rounded-full mb-4 border shadow">
    <?php endif; ?>
    
<h2 class="text-2xl font-bold mb-1">About Me</h2>

    <?php if (!empty($aboutData["name"])): ?>
        <h3 class="text-xl font-semibold mb-2"><?= htmlspecialchars($aboutData["name"]) ?></h3>
    <?php endif; ?>

    <p class="text-slate-700 leading-relaxed whitespace-pre-line">
        <?= htmlspecialchars($aboutData["content"] ?? "") ?>
    </p>
</section>

<div class="max-w-4xl mx-auto p-4">

<section id="projects" class="mt-8">
  <h2 class="text-xl font-bold">Projects</h2>

  <div class="mt-3 grid md:grid-cols-2 gap-4">
    <?php if (mysqli_num_rows($projects) > 0): ?>
      <?php while ($p = mysqli_fetch_assoc($projects)): ?>
        <div class="rounded-2xl border bg-white p-4 shadow-sm">
          <h3 class="font-bold text-lg"><?= htmlspecialchars($p["title"]) ?></h3>
          <p class="text-sm text-slate-600 mt-1"><?= htmlspecialchars($p["description"]) ?></p>

          <?php if (!empty($p["link"])): ?>
            <a href="<?= htmlspecialchars($p["link"]) ?>" target="_blank"
               class="text-blue-600 text-sm underline mt-2 inline-block">
              View Project →
            </a>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-sm text-slate-600">No projects yet. (Add some in admin)</p>
    <?php endif; ?>
  </div>
</section>

<section id="education" class="mt-10">
  <h2 class="text-xl font-bold">Education</h2>

  <div class="mt-3 space-y-3">
    <?php if (mysqli_num_rows($education) > 0): ?>
      <?php while ($e = mysqli_fetch_assoc($education)): ?>
        <div class="rounded-xl border bg-white p-4 shadow-sm">
          <h3 class="font-bold"><?= htmlspecialchars($e["school"]) ?></h3>
          <p class="text-sm text-slate-700"><?= htmlspecialchars($e["course"]) ?></p>
          <p class="text-xs text-slate-500"><?= htmlspecialchars($e["year"]) ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-sm text-slate-600">No education records yet.</p>
    <?php endif; ?>
  </div>
</section>

<section id="skills" class="mt-10 mb-20">
  <h2 class="text-xl font-bold">Skills</h2>

  <div class="mt-3 grid grid-cols-2 md:grid-cols-3 gap-3">
    <?php if (mysqli_num_rows($skills) > 0): ?>
      <?php while ($s = mysqli_fetch_assoc($skills)): ?>
        <div class="rounded-xl border bg-white p-3 shadow-sm">
          <p class="font-semibold"><?= htmlspecialchars($s["skill_name"]) ?></p>
          <p class="text-xs text-slate-500"><?= htmlspecialchars($s["level"]) ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-sm text-slate-600">No skills added yet.</p>
    <?php endif; ?>
  </div>
</section>

</div>

</body>
</html>
