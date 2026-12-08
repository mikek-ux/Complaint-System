<?php
require "config.php";
require "functions.php";
requireStudent();

$stmt = $pdo->prepare("SELECT * FROM complaints WHERE student_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION["student_id"]]);
$complaints = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
<div class="brand">Starlight University</div>
<nav><a href="dashboard.php">Dashboard</a><a href="submit_complaint.php">New Complaint</a><a href="logout.php">Logout</a></nav>
</header>
<main class="container">
<div class="page-head">
    <div><h1>Welcome, <?= e($_SESSION["student_name"]) ?></h1><p class="muted">Track your complaints and responses.</p></div>
    <a class="btn" href="submit_complaint.php">+ Submit Complaint</a>
</div>
<div class="card">
<h2>My Complaints</h2>
<?php if (!$complaints): ?>
<p>No complaints submitted yet.</p>
<?php else: ?>
<div class="table-wrap"><table>
<tr><th>Reference</th><th>Subject</th><th>Category</th><th>Status</th><th>Date</th><th>Action</th></tr>
<?php foreach ($complaints as $c): ?>
<tr>
<td><?= e($c["reference_no"]) ?></td>
<td><?= e($c["subject"]) ?></td>
<td><?= e($c["category"]) ?></td>
<td><span class="badge <?= complaintStatusClass($c["status"]) ?>"><?= e($c["status"]) ?></span></td>
<td><?= e(date("d M Y", strtotime($c["created_at"]))) ?></td>
<td><a href="view_complaint.php?id=<?= (int)$c["id"] ?>">View</a></td>
</tr>
<?php endforeach; ?>
</table></div>
<?php endif; ?>
</div>
</main>
</body>
</html>
