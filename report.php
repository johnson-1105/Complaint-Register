<?php
session_start();
if ($_SESSION["role"] != "student") {
    header("Location: index.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("data.json"), true);

    $new = [
        "title" => $_POST["title"],
        "location" => $_POST["location"],
        "desc" => $_POST["desc"],
        "status" => "Pending"
    ];

    $data[] = $new;

    file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT));

    header("Location: complaints.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Report Issue</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="app-bg">

<div class="card">
<h2>Report Issue</h2>

<form method="POST">
<input type="text" name="title" placeholder="Issue Title" required>
<input type="text" name="location" placeholder="Location" required>
<textarea name="desc" placeholder="Description"></textarea>

<button type="submit">Submit</button>
</form>

<a href="student.php">⬅ Back</a>
</div>

</body>
</html>