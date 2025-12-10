<?php
require "protect.php";
require "../config.php";

$id = (int)$_GET["id"];

// Load existing project
$stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $github = $_POST["github_link"];

    // Update project
    $update = $conn->prepare("UPDATE projects SET title = ?, description = ?, github_link = ? WHERE id = ?");
    $update->bind_param("sssi", $title, $description, $github, $id);
    $update->execute();

    header("Location: projects.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Edit Project</h1>

<form method="POST" class="bg-white p-4 rounded-xl shadow w-96">

    <input type="text" name="title" 
           value="<?= htmlspecialchars($data['title']) ?>"
           class="w-full p-2 mb-2 border rounded" required>

    <textarea name="description" 
              class="w-full p-2 mb-2 border rounded" required><?= htmlspecialchars($data['description']) ?></textarea>

    <input type="text" name="github_link" 
           value="<?= htmlspecialchars($data['github_link']) ?>"
           class="w-full p-2 mb-2 border rounded" required>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    <a href="dashboard.php"class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded"> ← Back to Dashboard</a>

</form>

</body>
</html>
