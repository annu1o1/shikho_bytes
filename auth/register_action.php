<?php
require_once __DIR__ . "/../config/app.php";

$full_name = trim($_POST['full_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$role      = $_POST['role'] ?? 'student';

if (!$full_name || !$email || !$password) {
    $_SESSION['error'] = "All fields are required";
    redirect("/auth/register.php");
}

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['error'] = "Email already exists";
    redirect("/auth/register.php");
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (full_name, email, password_hash, role)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $full_name, $email, $password_hash, $role);
$stmt->execute();

redirect("/auth/login.php");
