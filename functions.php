<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function requireStudent() {
    if (empty($_SESSION['student_id'])) {
        header("Location: login.php");
        exit;
    }
}

function requireStaff() {
    if (empty($_SESSION['staff_id'])) {
        header("Location: login.php");
        exit;
    }
}

function requireAdmin() {
    if (empty($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit;
    }
}

function complaintStatusClass($status) {
    return match ($status) {
        'Pending' => 'pending',
        'In Progress' => 'progress',
        'Resolved' => 'resolved',
        'Rejected' => 'rejected',
        default => 'pending'
    };
}
?>
