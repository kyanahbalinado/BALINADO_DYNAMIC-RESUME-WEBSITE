<?php 
require "protect.php";
require "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $github = $_POST["github_link"];

    $stmt = $conn->prepare("INSERT INTO projects (title, description, github_link) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $github);
    $stmt->execute();

    header("Location: projects.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Add Project</h1>

<form method="POST" class="bg-white p-4 rounded-xl shadow w-96">

    <input type="text" name="title" placeholder="Project Title" 
           class="w-full p-2 mb-2 border rounded" required>

    <textarea name="description" placeholder="Description" 
              class="w-full p-2 mb-2 border rounded" required></textarea>

    <input type="text" name="github_link" placeholder="GitHub Link" 
           class="w-full p-2 mb-2 border rounded" required>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
    <a href="dashboard.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Dashboard
</a>


</form>

</body>
</html>
