<?php
require "protect.php";
require "../config.php";

$rows = mysqli_query($conn, "SELECT * FROM education ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Education</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Education</h1>

<a href="add_education.php" class="bg-blue-600 text-white px-3 py-1 rounded">Add Education</a>
<a href="dashboard.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Dashboard
</a>

<table class="w-full mt-4 bg-white border rounded-xl shadow">
  <tr class="border-b bg-slate-50">
    <th class="p-2">School</th>
    <th class="p-2">Course</th>
    <th class="p-2">Year</th>
    <th class="p-2">Actions</th>
  </tr>

  <?php while($row = mysqli_fetch_assoc($rows)): ?>
  <tr class="border-b">
    <td class="p-2"><?= htmlspecialchars($row["school"]) ?></td>
    <td class="p-2"><?= htmlspecialchars($row["course"]) ?></td>
    <td class="p-2"><?= htmlspecialchars($row["year"]) ?></td>
    <td class="p-2">
      <a class="text-blue-600" href="edit_education.php?id=<?= $row["id"] ?>">Edit</a> |
      <a class="text-red-600" href="delete_education.php?id=<?= $row["id"] ?>" onclick="return confirm('Delete this education entry?')">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>

</table>

<a href="dashboard.php" class="text-blue-600 underline text-sm mt-4 inline-block">← Back to Dashboard</a>

</body>
</html>
