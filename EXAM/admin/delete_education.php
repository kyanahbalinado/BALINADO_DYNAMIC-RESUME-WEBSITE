<?php
require "protect.php";
require "../config.php";

$id = (int)$_GET["id"];

$stmt = $conn->prepare("DELETE FROM education WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: education.php");
exit();
?>
