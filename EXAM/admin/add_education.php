<?php
require "protect.php";
require "../config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $school = $_POST["school"];
    $course = $_POST["course"];
    $year   = $_POST["year"];

    $stmt = $conn->prepare("INSERT INTO education (school, course, year) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $school, $course, $year);
    $stmt->execute();

    header("Location: education.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Education</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Add Education</h1>

<form method="POST" class="bg-white p-4 rounded-xl shadow w-96">
  <input type="text" name="school" placeholder="School" class="w-full p-2 mb-2 border rounded" required>
  <input type="text" name="course" placeholder="Course / Strand" class="w-full p-2 mb-2 border rounded" required>
  <input type="text" name="year" placeholder="Year (ex: 2021-2025)" class="w-full p-2 mb-2 border rounded" required>
  <button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
  <a href="dashboard.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Dashboard
</a>

</form>

</body>
</html>
