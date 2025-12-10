<?php
require "protect.php";
require "../config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $skill = $_POST["skill_name"];
    $level = $_POST["level"];

    $stmt = $conn->prepare("INSERT INTO skills (skill_name, level) VALUES (?, ?)");
    $stmt->bind_param("ss", $skill, $level);
    $stmt->execute();

    header("Location: skills.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Skill</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Add Skill</h1>

<form method="POST" class="bg-white p-4 rounded-xl shadow w-96">
  <input type="text" name="skill_name" placeholder="Skill (e.g., Python)" class="w-full p-2 mb-2 border rounded" required>
  <input type="text" name="level" placeholder="Level (e.g., Beginner/Intermediate)" class="w-full p-2 mb-2 border rounded" required>
  <button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
  <a href="dashboard.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Dashboard
</a>

</form>

</body>
</html>
