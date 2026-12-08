<?php
require "config.php";
require "functions.php";
requireStudent();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT c.*, s.name, s.reg_no, s.email, st.name AS staff_name FROM complaints c JOIN students s ON s.id=c.student_id LEFT JOIN staff st ON st.id=c.assigned_staff_id WHERE c.id=? AND c.student_id=?");
$stmt->execute([$id, $_SESSION["student_id"]]);
$c = $stmt->fetch();

if (!$c) {
    die("Complaint not found.");
}
?>
<!DOCTYPE html>
<html>
<head><title>Complaint <?= e($c["reference_no"]) ?></title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header class="topbar"><div class="brand">Starlight University</div><nav><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></nav></header>
<main class="container narrow">
<div class="card">
<h1><?= e($c["subject"]) ?></h1>
<p><strong>Reference:</strong> <?= e($c["reference_no"]) ?></p>
<p><strong>Category:</strong> <?= e($c["category"]) ?></p>
<p><strong>Assigned Staff:</strong> <?= e($c["staff_name"] ?: "Not yet assigned") ?></p>
<p><strong>Status:</strong> <span class="badge <?= complaintStatusClass($c["status"]) ?>"><?= e($c["status"]) ?></span></p>
<p><strong>Submitted:</strong> <?= e(date("d M Y H:i", strtotime($c["created_at"]))) ?></p>
<hr>
<h3>Description</h3>
<p class="pre"><?= e($c["description"]) ?></p>
<?php if (!empty($c["admin_response"])): ?>
<hr><h3>University Response</h3><p class="pre"><?= e($c["admin_response"]) ?></p>
<?php endif; ?>
<a class="btn secondary" href="dashboard.php">Back</a>
</div>
</main>
</body>
</html>
