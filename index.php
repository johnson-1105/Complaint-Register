<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST["role"];
    $password = $_POST["password"];

    if ($role == "admin") {
        if ($password == "admin@123") {
            $_SESSION["role"] = "admin";
            header("Location: admin.php");
        } else {
            $error = "Wrong admin password!";
        }
    } else {
        $_SESSION["role"] = "student";
        header("Location: student.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
<h2>Complaint Raiser</h2>
<h2>Login</h2>

<form method="POST">

<select name="role" id="role">
  <option value="student">Student</option>
  <option value="admin">Admin</option>
</select>

<input type="password" id="password" name="password" placeholder="Enter admin password" style="display:none;">

<button type="submit">Login</button>

</form>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</div>
<script>
const roleSelect = document.getElementById("role");
const passwordField = document.getElementById("password");

roleSelect.addEventListener("change", function() {
    if (this.value === "admin") {
        passwordField.style.display = "block";
    } else {
        passwordField.style.display = "none";
    }
});
</script>
</body>
</html>