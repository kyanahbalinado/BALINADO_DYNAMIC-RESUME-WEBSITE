<?php
require "protect.php";
require "../config.php";

$id = (int)$_GET["id"];
$res = mysqli_query($conn, "SELECT * FROM education WHERE id=$id");
$data = mysqli_fetch_assoc($res);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $school = $_POST["school"];
    $course = $_POST["course"];
    $year   = $_POST["year"];

    $stmt = $conn->prepare("UPDATE education SET school=?, course=?, year=? WHERE id=?");
    $stmt->bind_param("sssi", $school, $course, $year, $id);
    $stmt->execute();

    header("Location: education.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Education</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Edit Education</h1>

<form method="POST" class="bg-white p-4 rounded-xl shadow w-96">
  <input type="text" name="school" value="<?= htmlspecialchars($data["school"]) ?>" class="w-full p-2 mb-2 border rounded" required>
  <input type="text" name="course" value="<?= htmlspecialchars($data["course"]) ?>" class="w-full p-2 mb-2 border rounded" required>
  <input type="text" name="year" value="<?= htmlspecialchars($data["year"]) ?>" class="w-full p-2 mb-2 border rounded" required>
  <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
  <a href="dashboard.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Dashboard
</a>

</form>

</body>
</html>
