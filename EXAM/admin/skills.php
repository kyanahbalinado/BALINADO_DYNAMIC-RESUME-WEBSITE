<?php
require "protect.php";
require "../config.php";

$rows = mysqli_query($conn, "SELECT * FROM skills ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Skills</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Skills</h1>

<a href="add_skill.php" class="bg-blue-600 text-white px-3 py-1 rounded">Add Skill</a>
<a href="dashboard.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Dashboard
</a>

<table class="w-full mt-4 bg-white border rounded-xl shadow">
  <tr class="border-b bg-slate-50">
    <th class="p-2">Skill</th>
    <th class="p-2">Level</th>
    <th class="p-2">Actions</th>
  </tr>

  <?php while($row = mysqli_fetch_assoc($rows)): ?>
  <tr class="border-b">
    <td class="p-2"><?= htmlspecialchars($row["skill_name"]) ?></td>
    <td class="p-2"><?= htmlspecialchars($row["level"]) ?></td>
    <td class="p-2">
      <a class="text-blue-600" href="edit_skill.php?id=<?= $row["id"] ?>">Edit</a> |
      <a class="text-red-600" href="delete_skill.php?id=<?= $row["id"] ?>" onclick="return confirm('Delete this skill?')">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>

</table>

</body>
</html>
