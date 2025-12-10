<?php
require "protect.php";
require "../config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $content = $_POST["content"];

    $stmt = $conn->prepare("INSERT INTO about (content) VALUES (?)");
    $stmt->bind_param("s", $content);
    $stmt->execute();

    header("Location: about.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add About</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Add About Information</h1>

<form method="POST" class="bg-white p-4 rounded-xl shadow w-96">
<textarea name="content" placeholder="Write something about yourself..." class="w-full p-2 mb-2 border rounded h-40"></textarea>

<button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
</form>

<a href="about.php" class="text-blue-600 underline inline-block mt-3">← Back</a>

</body>
</html>
