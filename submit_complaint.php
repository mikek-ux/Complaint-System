<?php
require "config.php";
require "functions.php";
requireStudent();

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $category = trim($_POST["category"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $allowed = ["Academic", "Finance", "Accommodation", "ICT", "Library", "Security", "Facilities", "Other"];

    if (!in_array($category, $allowed, true) || $subject === "" || $description === "") {
        $error = "Please complete all fields.";
    } else {
        do {
            $reference = "STL-" . date("Ymd") . "-" . strtoupper(bin2hex(random_bytes(3)));
            $check = $pdo->prepare("SELECT id FROM complaints WHERE reference_no = ?");
            $check->execute([$reference]);
        } while ($check->fetch());

        $stmt = $pdo->prepare("INSERT INTO complaints (student_id, reference_no, category, subject, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION["student_id"], $reference, $category, $subject, $description]);

        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Submit Complaint</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
<div class="brand">Starlight University</div>
<nav><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<main class="container narrow">
<div class="card">
<h1>Submit a Complaint</h1>
<p class="muted">Provide clear and factual information so the responsible office can respond quickly.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<label>Category</label>
<select name="category" required>
<option value="">Select category</option>
<option>Academic</option><option>Finance</option><option>Accommodation</option>
<option>ICT</option><option>Library</option><option>Security</option>
<option>Facilities</option><option>Other</option>
</select>
<label>Subject</label>
<input type="text" name="subject" maxlength="150" required>
<label>Description</label>
<textarea name="description" rows="8" maxlength="5000" required></textarea>
<button class="btn" type="submit">Submit Complaint</button>
<a class="btn secondary" href="dashboard.php">Cancel</a>
</form>
</div>
</main>
</body>
</html>
