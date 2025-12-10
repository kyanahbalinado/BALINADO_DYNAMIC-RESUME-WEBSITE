<?php
session_start();
require "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];
    
    if ($username === "admin" && $password === "1234") {
        $_SESSION["admin"] = true;
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $message = "Incorrect username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 h-screen flex items-center justify-center">

<div class="bg-white p-6 rounded-2xl shadow-md w-80">
    <h2 class="text-xl font-bold mb-4 text-center">Admin Login</h2>

    <?php if ($message): ?>
        <p class="text-red-600 text-sm mb-2"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" class="w-full mb-2 border rounded p-2">
        <input type="password" name="password" placeholder="Password" class="w-full mb-3 border rounded p-2">
        
        <button class="bg-blue-600 w-full p-2 rounded text-white">Login</button>
    </form>
</div>

</body>
</html>
