<?php
require 'db.php';
session_start();

$file_name = $_FILES['save_file']['name'] ?? '';
$file_tmp = $_FILES['save_file']['tmp_name'] ?? '';

$save_name = $_POST['save_name'] ?? '';
$game_id = $_POST['game_id'] ?? '';
$user_id = $_SESSION['user_id'] ?? '';

if (isset($_POST['save_id_share'], $_POST['friend_id']) && !empty($_POST['save_id_share']) && !empty($_POST['friend_id'])) {

    $save_id_share = (int) $_POST['save_id_share'];
    $friend_id_share = $_POST['friend_id'];

    if (!is_array($friend_id_share)) {
        $friend_id_share = [$friend_id_share];
    }

    foreach ($friend_id_share as $id) {
        $id = (int) $id;

        $sql = "INSERT INTO save_users(uploader_id, receiver_id, save_id) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $id, $save_id_share]);
    }

    header('Location: indexTest.php?success=save_shared');
    exit;
}

if (isset($_POST['save_id_dl']) && !empty($_POST['save_id_dl']) && isset($_POST['uploader_id']) && !empty($_POST['uploader_id'])) {

    $save_id_dl = (int) $_POST['save_id_dl'];
    $uploader_id = (int) $_POST['uploader_id'];

    $sql = "SELECT user_id FROM saves WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$save_id_dl]);
    $save_owner = $stmt->fetchColumn();

    $sql = "SELECT save_path FROM saves WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$save_id_dl, $user_id]);
    $save = $stmt->fetch();

    if ($save && file_exists($save['save_path'])) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($save['save_path']) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($save['save_path']));
        readfile($save['save_path']);
        exit;
    } else {
        header('Location: indexTest.php?error=Save not found');
        exit;
    }
}

if (isset($_POST['save_id_del']) && !empty($_POST['save_id_del'])) {

    $save_id_del = (int) $_POST['save_id_del'];

    $sql = "SELECT save_path FROM saves WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$save_id_del, $user_id]);
    $save = $stmt->fetch();

    if ($save) {

        if (file_exists($save['save_path'])) {
            unlink($save['save_path']);
        }

        $sql = "DELETE FROM saves WHERE id = ? AND user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$save_id_del, $user_id]);

        header('Location: indexTest.php?success=save_deleted');
        exit;

    } else {
        header('Location: indexTest.php?error=Save not found');
        exit;
    }
}

if (empty($save_name) || empty($file_name) || empty($game_id) || empty($user_id)) {
    header('Location: indexTest.php?error=All fields are required');
    exit;
}

$target_dir = "gameSave/";

if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$target_file = $target_dir . basename($file_name);
if (!move_uploaded_file($file_tmp, $target_file)) {
    header('Location: indexTest.php?error=Upload failed');
    exit;
}

$sql = "INSERT INTO saves (user_id, game_id, save_name, save_path) VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $game_id, $save_name, $target_file]);
header('Location: indexTest.php');
exit;
?>