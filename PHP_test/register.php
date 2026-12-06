<?php
require 'db.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$create_at = date('Y-m-d H:i:s');
$password2 = $_POST['confirm_password'];
$sexe = $_POST['sexe'];

if ($password !== $password2) {
    header('Location: indexTest.php?error=Passwords do not match');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    header('Location: indexTest.php?error=Email already exists');
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (account_name, email, password, creation, sexe) VALUES (?, ?, ?, ?, ?)');
$stmt->execute([$username, $email, $passwordHash, $create_at, $sexe]);
header('Location: indexTest.php');
exit;
?>