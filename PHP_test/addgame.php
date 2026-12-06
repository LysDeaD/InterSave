<?php
require 'db.php';

$game_name = $_POST['game_name'];
$game_description = $_POST['game_description'];
$genre_id = $_POST['genre_id'];

$file_name = $_FILES['game_image']['name'];
$file_tmp = $_FILES['game_image']['tmp_name'];

if (empty($game_name) || empty($game_description) || empty($genre_id) || empty($file_name)) {
    header('Location: indexTest.php?error=All fields are required');
    exit;
}

$target_dir = "gameImg/";

if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$target_file = $target_dir . basename($file_name);
if (!move_uploaded_file($file_tmp, $target_file)) {
    header('Location: indexTest.php?error=Upload failed');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM games WHERE game_name = ?');
$stmt->execute([$game_name]);
$game_id = $stmt->fetch();

if ($game_id) {
    header('Location: indexTest.php?error=Game already exists');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO games (game_name, description, img) VALUES (?, ?, ?)');
$stmt->execute([$game_name, $game_description, $target_file]);
$game_id = $pdo->lastInsertId();

$stmt = $pdo->prepare('INSERT INTO game_genre (game_id, genre_id) VALUES (?, ?)');

foreach($genre_id as $id) {
    $stmt->execute([$game_id, $id]);
}

header('Location: indexTest.php');
exit;
?>