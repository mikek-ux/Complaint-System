<?php
require "config.php";
require "functions.php";

$error = "";
$success = isset($_GET["registered"]) ? "Account created successfully. You can now log in." : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "student";

    if ($role === "admin") {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin["password"])) {
            session_regenerate_id(true);
            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_name"] = $admin["name"];
            header("Location: admin/dashboard.php");
            exit;
        }
    } elseif ($role === "staff") {
        $stmt = $pdo->prepare("SELECT * FROM staff WHERE email = ?");
        $stmt->execute([$email]);
        $staff = $stmt->fetch();

        if ($staff && password_verify($password, $staff["password"])) {
            session_regenerate_id(true);
            $_SESSION["staff_id"] = $staff["id"];
            $_SESSION["staff_name"] = $staff["name"];
            $_SESSION["staff_category"] = $staff["category"];
            header("Location: staff/dashboard.php");
            exit;
        }
    } else {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
        $stmt->execute([$email]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student["password"])) {
            session_regenerate_id(true);
            $_SESSION["student_id"] = $student["id"];
            $_SESSION["student_name"] = $student["name"];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Invalid email, password or account type.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Starlight University</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth-page">
<div class="form-card">
<h2>Starlight University</h2>
<p class="muted">Complaint Management System</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
<form method="post">
    <label>Account Type</label>
    <select name="role">
        <option value="student">Student</option>
        <option value="admin">Administrator</option>
        <option value="staff">Staff</option>
    </select>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button class="btn" type="submit">Login</button>
</form>
<p><a href="register.php">Create student account</a></p>
</div>
</div>
</body>
</html>
