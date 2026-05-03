<?php
session_start();

if ($_SESSION["role"] != "admin") {
    header("Location: index.php");
}

$id = $_GET["id"];
$status = $_GET["status"];

$data = json_decode(file_get_contents("data.json"), true);

$data[$id]["status"] = $status;

file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT));

header("Location: complaints.php");
?>