<?php
require "../config.php";
require "../functions.php";
requireAdmin();
$total = $pdo->query("SELECT COUNT(*) FROM complaints")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status='Pending'")->fetchColumn();
$progress = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status='In Progress'")->fetchColumn();
$resolved = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status='Resolved'")->fetchColumn();
$complaints = $pdo->query("SELECT c.*, s.name, s.reg_no, st.name AS staff_name FROM complaints c JOIN students s ON s.id=c.student_id LEFT JOIN staff st ON st.id=c.assigned_staff_id ORDER BY c.created_at DESC")->fetchAll();
?>
<!DOCTYPE html><html><head><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<header class="topbar"><div class="brand">Starlight University - Admin</div><nav><a href="dashboard.php">Dashboard</a><a href="staff.php">Staff</a><a href="../logout.php">Logout</a></nav></header>
<main class="container"><div class="page-head"><div><h1>Administrator Dashboard</h1><p class="muted">Assign complaints to the responsible staff member or office.</p></div><a class="btn" href="staff.php">+ Manage Staff</a></div>
<div class="stats"><div class="stat"><span>Total</span><strong><?= $total ?></strong></div><div class="stat"><span>Pending</span><strong><?= $pending ?></strong></div><div class="stat"><span>In Progress</span><strong><?= $progress ?></strong></div><div class="stat"><span>Resolved</span><strong><?= $resolved ?></strong></div></div>
<div class="card"><h2>All Complaints</h2><div class="table-wrap"><table><tr><th>Reference</th><th>Student</th><th>Category</th><th>Subject</th><th>Assigned Staff</th><th>Status</th><th>Action</th></tr>
<?php foreach ($complaints as $c): ?><tr><td><?= e($c["reference_no"]) ?></td><td><?= e($c["name"]) ?> (<?= e($c["reg_no"]) ?>)</td><td><?= e($c["category"]) ?></td><td><?= e($c["subject"]) ?></td><td><?= e($c["staff_name"] ?: "Not assigned") ?></td><td><span class="badge <?= complaintStatusClass($c["status"]) ?>"><?= e($c["status"]) ?></span></td><td><a href="manage.php?id=<?= (int)$c["id"] ?>">Manage / Assign</a></td></tr><?php endforeach; ?>
</table></div></div></main></body></html>