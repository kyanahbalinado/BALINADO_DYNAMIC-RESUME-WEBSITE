<?php
require "protect.php";
require "../config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $content = $_POST["content"];

    $picName = null;
    if (!empty($_FILES["profile_pic"]["name"])) {
        $ext = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
        $picName = "profile_" . time() . "." . $ext;
        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], "../uploads/" . $picName);
    }

    $check = mysqli_query($conn, "SELECT id FROM about LIMIT 1");

    if (mysqli_num_rows($check) > 0) {
        $row = mysqli_fetch_assoc($check);

        if ($picName) {
            $stmt = $conn->prepare("UPDATE about SET name=?, content=?, profile_pic=? WHERE id=?");
            $stmt->bind_param("sssi", $name, $content, $picName, $row['id']);
        } else {
            $stmt = $conn->prepare("UPDATE about SET name=?, content=? WHERE id=?");
            $stmt->bind_param("ssi", $name, $content, $row['id']);
        }

    } else {
        $stmt = $conn->prepare("INSERT INTO about (name, content, profile_pic) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $content, $picName);
    }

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

<form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded-xl shadow w-96">

<label class="font-semibold">Full Name:</label>
<input type="text" name="name" required 
       class="w-full p-2 mb-2 border rounded" 
       placeholder="Enter your name">

<label class="font-semibold">About Content:</label>
<textarea name="content" class="w-full p-2 mb-2 border rounded h-40"><?php echo htmlspecialchars("
I’m someone who enjoys the little things that make life feel lighter. I love watching movies and series, listening to music, and anything related to cars and animals. These help me relax, inspire me, and keep me balanced. They reflect who I am—curious, observant, and easy to connect with.

Life Motto: “Stay true, stay kind, and keep moving forward.” I believe that choosing kindness and staying true to myself will always lead me in the right direction.

I keep a small bucket list that motivates me daily—buying my dream car (Subaru WRX), becoming a billionaire someday, and traveling the world to experience different cultures.

My family is my strength because they push and motivate me, but also my weakness because I care deeply and fear losing them. I’m good at multitasking and balancing responsibilities. One of my biggest fears is being alone, which is why I value loyalty and genuine relationships.

Overall, I dream big, work hard, and stay grateful for the people around me. I’m constantly growing, improving, and building a life I can be proud of.
"); ?></textarea>

<label class="font-semibold">Profile Picture:</label>
<input type="file" name="profile_pic" class="w-full p-2 mb-2 border rounded">

<button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
</form>

<a href="../index.php" 
   class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded">
   ← Back to Main Dashboard
</a>

</body>
</html>
