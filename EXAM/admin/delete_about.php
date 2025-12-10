<?php
require "protect.php";
require "../config.php";

$id = $_GET["id"];

mysqli_query($conn, "DELETE FROM about WHERE id=$id");

header("Location: about.php");
exit();
?>
