<?php
require "protect.php";
require "../config.php";

$id = $_GET["id"];
$res = mysqli_query($conn, "SELECT profile_pic FROM about WHERE id=$id");
$data = mysqli_fetch_assoc($res);

if (!empty($data["profile_pic"])) {
    unlink("../uploads/" . $data["profile_pic"]);
}

mysqli_query($conn, "DELETE FROM about WHERE id=$id");
header("Location: about.php");
exit();
?>
