<?php
session_start();
if (!isset($_SESSION["role"])) {
    header("Location: index.php");
    exit();
}
$data = json_decode(file_get_contents("data.json"), true) ?? [];
$total = count($data);
$pending = count(array_filter($data, fn($c) => $c["status"] == "Pending"));
$progress = count(array_filter($data, fn($c) => $c["status"] == "In Progress"));
$done = count(array_filter($data, fn($c) => $c["status"] == "Resolved"));

$percent = $total > 0 ? round(($done / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Complaints</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="app-bg">

<div class="card">
<h2>All Complaints</h2>
<p>Total: <?php echo $total; ?></p>
<p>Pending: <?php echo $pending; ?></p>
<p>In Progress: <?php echo $progress; ?></p>
<p>Resolved: <?php echo $done; ?></p>

<p>Completion: <?php echo $percent; ?>%</p>
<div class="progress-bar">
  <div class="progress-fill" style="width: <?php echo $percent; ?>%;"></div>
</div>

<?php if (empty($data)): ?>
  <p>No complaints yet</p>
<?php endif; ?>

<?php foreach ($data as $i => $c): ?>
  <div class="item">
    <p><b><?php echo $c["title"]; ?></b></p>
   <p>📍 <?php echo $c["location"]; ?></p>
    <p><?php echo $c["desc"]; ?></p>

  <?php
$status = strtolower($c["status"]);

if ($status == "pending") {
    $statusClass = "pending";
} elseif ($status == "in progress") {
    $statusClass = "progress";
} else {
    $statusClass = "done";
}
?>

<span class="status <?php echo $statusClass; ?>">
  <?php echo $c["status"]; ?>
</span>

    <br>

    <?php if ($_SESSION["role"] == "admin" && $c["status"] != "Resolved"): ?>
      <a href="update.php?id=<?php echo $i; ?>&status=In Progress">Start</a>
      <a href="update.php?id=<?php echo $i; ?>&status=Resolved">Resolve</a>
    <?php endif; ?>

  </div>
  <hr>
<?php endforeach; ?>

<a href="<?php echo $_SESSION["role"] == "admin" ? 'admin.php' : 'student.php'; ?>">
⬅ Back
</a>
</div>

</body>
</html>