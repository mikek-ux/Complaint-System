<?php
require "config.php";
require "functions.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $reg_no = trim($_POST["reg_no"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || $reg_no === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Fill all fields correctly. Password must be at least 6 characters.";
    } else {
        $check = $pdo->prepare("SELECT id FROM students WHERE email = ? OR reg_no = ?");
        $check->execute([$email, $reg_no]);

        if ($check->fetch()) {
            $error = "The email or registration number is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO students (name, reg_no, email, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $reg_no, $email, $hash]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Starlight University</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth-page">
<div class="form-card">
<h2>Create Student Account</h2>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
    <label>Full Name</label>
    <input type="text" name="name" required>
    <label>Registration Number</label>
    <input type="text" name="reg_no" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" minlength="6" required>
    <button class="btn" type="submit">Register</button>
</form>
<p><a href="login.php">Already have an account? Login</a></p>
</div>
</div>
</body>
</html>
