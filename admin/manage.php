<?php
require "../config.php";
require "../functions.php";
requireAdmin();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT c.*, s.name, s.reg_no, s.email, st.name AS staff_name FROM complaints c JOIN students s ON s.id=c.student_id LEFT JOIN staff st ON st.id=c.assigned_staff_id WHERE c.id=?");
$stmt->execute([$id]);
$c = $stmt->fetch();
if (!$c) die("Complaint not found.");

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $status = $_POST["status"] ?? "";
    $response = trim($_POST["admin_response"] ?? "");
    $staff_id = (int)($_POST["staff_id"] ?? 0);
    $allowed = ["Pending", "In Progress", "Resolved", "Rejected"];

    if (in_array($status, $allowed, true)) {
        $update = $pdo->prepare("UPDATE complaints SET status=?, admin_response=?, assigned_staff_id=?, updated_at=NOW() WHERE id=?");
        $update->execute([$status, $response, $staff_id > 0 ? $staff_id : null, $id]);
        header("Location: manage.php?id=" . $id . "&updated=1");
        exit;
    }
}

$staffStmt = $pdo->prepare("SELECT id, name, category FROM staff WHERE category = ? OR category = 'All' ORDER BY name");
$staffStmt->execute([$c["category"]]);
$staff = $staffStmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Complaint</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<header class="topbar"><div class="brand">Starlight University - Admin</div><nav><a href="dashboard.php">Dashboard</a><a href="../logout.php">Logout</a></nav></header>
<main class="container narrow">
<div class="card">
<h1>Manage Complaint</h1>
<?php if (isset($_GET["updated"])): ?><div class="alert success">Complaint updated successfully.</div><?php endif; ?>
<p><strong>Reference:</strong> <?= e($c["reference_no"]) ?></p>
<p><strong>Student:</strong> <?= e($c["name"]) ?> (<?= e($c["reg_no"]) ?>)</p>
<p><strong>Email:</strong> <?= e($c["email"]) ?></p>
<p><strong>Category:</strong> <?= e($c["category"]) ?></p>
<p><strong>Assigned Staff:</strong> <?= e($c["staff_name"] ?: "Not assigned") ?></p>
<p><strong>Subject:</strong> <?= e($c["subject"]) ?></p>
<h3>Complaint</h3><p class="pre"><?= e($c["description"]) ?></p>
<hr>
<form method="post">
<label>Assign Staff for this Problem</label>
<select name="staff_id">
<option value="0">-- Not assigned --</option>
<?php foreach ($staff as $member): ?>
<option value="<?= (int)$member["id"] ?>" <?= ((int)$c["assigned_staff_id"] === (int)$member["id"]) ? "selected" : "" ?>><?= e($member["name"]) ?> (<?= e($member["category"]) ?>)</option>
<?php endforeach; ?>
</select>
<label>Status</label>
<select name="status" required>
<?php foreach (["Pending","In Progress","Resolved","Rejected"] as $s): ?>
<option <?= $c["status"]===$s ? "selected" : "" ?>><?= $s ?></option>
<?php endforeach; ?>
</select>
<label>Response / Action Taken</label>
<textarea name="admin_response" rows="8" maxlength="5000"><?= e($c["admin_response"]) ?></textarea>
<button class="btn" type="submit">Save Update</button>
<a class="btn secondary" href="dashboard.php">Back</a>
</form>
</div>
</main>
</body>
</html>
