<?php 
require 'db.php';
session_start();

if (isset($_POST['accept_friend'])) {
    acc_friend($_POST['accept_friend']);
}

if (isset($_POST['reject_friend'])) {
    rej_friend($_POST['reject_friend']);
}

if (isset($_POST['cancel_friend'])) {
    cancel_friend($_POST['cancel_friend']);
}

function acc_friend ($friend_id) {
    global $pdo;

    $sql = "UPDATE friends SET state = 'accepted' WHERE id_user1 = ? AND id_user2 = ? AND state = 'pending'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['accept_friend'], $_SESSION['user_id']]);
    header('Location: indexTest.php?success=friend_accepted');
    exit;
}

function rej_friend ($friend_id) {
    global $pdo;

    $sql = "DELETE FROM friends WHERE id_user1 = ? AND id_user2 = ? AND state = 'pending'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['reject_friend'], $_SESSION['user_id']]);
    header('Location: indexTest.php?success=friend_rejected');
    exit;
}

function cancel_friend ($friend_id) {
    global $pdo;

    $sql = "DELETE FROM friends WHERE id_user1 = ? AND id_user2 = ? AND state = 'pending'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user_id'], $_POST['cancel_friend']]);
    header('Location: indexTest.php?success=friend_request_cancelled');
    exit;
}
?>