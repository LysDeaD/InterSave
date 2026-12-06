<?php 
require 'db.php';
session_start();

$friend_name = $_POST['friend_name'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT id FROM users WHERE account_name = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$friend_name]);
$friend = $stmt->fetch();

if ($friend) {
    $sql = "INSERT INTO friends (id_user1, id_user2) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $friend['id']]);
    header('Location: indexTest.php?success=friend_added');
    exit;
} else {
    header('Location: indexTest.php?error=friend_not_found');
    exit;
}
?>