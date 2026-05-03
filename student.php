<?php
session_start();
if ($_SESSION["role"] != "student") {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="app-bg">

<div class="card">
<h2>Student Dashboard</h2>

<a href="report.php">➕ Report Issue</a>
<a href="complaints.php">📋 View Complaints</a>
<a href="logout.php">🚪 Logout</a>
</div>

</body>
</html>