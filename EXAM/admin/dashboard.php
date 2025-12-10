<?php require "protect.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>

<div class="grid grid-cols-1 gap-4">

    <a href="projects.php" class="p-4 bg-white rounded-xl shadow border">Manage Projects</a>
    <a href="education.php" class="p-4 bg-white rounded-xl shadow border">Manage Education</a>
    <a href="skills.php" class="p-4 bg-white rounded-xl shadow border">Manage Skills</a>
    <a href="about.php" class="p-4 bg-white rounded-xl shadow border">Manage About Myself</a>
    <a href="../index.php" class="text-blue-600 underline text-sm mt-3">← Back to Website</a>

</div>

</body>
</html>
