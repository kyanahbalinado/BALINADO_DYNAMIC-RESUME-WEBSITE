<?php 
require "protect.php";
require "../config.php";

$results = mysqli_query($conn, "SELECT * FROM projects");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Projects</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Projects</h1>

<a href="add_project.php" class="bg-blue-600 text-white px-3 py-1 rounded">Add Project</a>
<a href="dashboard.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Dashboard
</a>

<table class="w-full mt-4 bg-white border rounded-xl shadow">
<tr class="border-b bg-slate-50">
    <th class="p-2">Title</th>
    <th class="p-2">Description</th>
    <th class="p-2">GitHub Link</th>
    <th class="p-2">Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($results)): ?>
<tr class="border-b">
    <td class="p-2"><?= htmlspecialchars($row["title"]) ?></td>
    <td class="p-2"><?= htmlspecialchars($row["description"]) ?></td>
    <td class="p-2">
        <a href="<?= htmlspecialchars($row["github_link"]) ?>" 
           class="text-blue-600 underline" 
           target="_blank">
           View Repo
        </a>
    </td>
    <td class="p-2">
        <a href="edit_project.php?id=<?= $row['id'] ?>" class="text-blue-600">Edit</a> |
        <a href="delete_project.php?id=<?= $row['id'] ?>" class="text-red-600">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
