<?php
require "protect.php";
require "../config.php";

$id = (int)$_GET["id"];

$stmt = $conn->prepare("DELETE FROM skills WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: skills.php");
exit();
?>
