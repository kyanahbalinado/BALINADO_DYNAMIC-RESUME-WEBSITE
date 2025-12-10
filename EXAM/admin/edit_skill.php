<?php
require "protect.php";
require "../config.php";

$id = (int)$_GET["id"];
$res = mysqli_query($conn, "SELECT * FROM skills WHERE id=$id");
$data = mysqli_fetch_assoc($res);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $skill = $_POST["skill_name"];
    $level = $_POST["level"];

    $stmt = $conn->prepare("UPDATE skills SET skill_name=?, level=? WHERE id=?");
    $stmt->bind_param("ssi", $skill, $level, $id);
    $stmt->execute();

    header("Location: skills.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Skill</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-slate-100">

<h1 class="text-2xl font-bold mb-4">Edit Skill</h1>

<form method="POST" class="bg-white p-4 rounded-xl shadow w-96">
  <input type="text" name="skill_name" value="<?= htmlspecialchars($data["skill_name"]) ?>" class="w-full p-2 mb-2 border rounded" required>
  <input type="text" name="level" value="<?= htmlspecialchars($data["level"]) ?>" class="w-full p-2 mb-2 border rounded" required>
  <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
  <a href="dashboard.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Dashboard
</a>

</form>

</body>
</html>
