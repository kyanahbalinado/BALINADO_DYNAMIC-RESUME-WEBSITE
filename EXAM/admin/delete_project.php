<?php
require "protect.php";
require "../config.php";

$id = $_GET["id"];

mysqli_query($conn, "DELETE FROM projects WHERE id=$id");

header("Location: projects.php");
exit();
?>
