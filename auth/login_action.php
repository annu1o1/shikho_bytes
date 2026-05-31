<?php
require_once __DIR__ . "/../config/app.php";

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password_hash'])) {
    $_SESSION['error'] = "Invalid email or password";
    redirect("/auth/login.php");
}

$_SESSION['user'] = [
    'id'   => $user['id'],
    'full_name' => $user['full_name'],
    'email' => $user['email'],
    'role' => $user['role']
];

if ($user['role'] === 'admin') {
    redirect("/admin/dashboard.php");
} elseif ($user['role'] === 'instructor') {
    redirect("/instructor/dashboard.php");
} else {
    redirect("/student/dashboard.php");
}
