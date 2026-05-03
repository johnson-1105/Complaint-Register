<?php
session_start();
if ($_SESSION["role"] != "admin") {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="app-bg">

<div class="card">
<h2>Admin Dashboard</h2>

<a href="complaints.php">📋 Manage Complaints</a>
<a href="logout.php">🚪 Logout</a>
</div>

</body>
</html>