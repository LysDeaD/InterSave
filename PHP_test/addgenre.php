<?php
require 'db.php';

$genre_name = $_POST['genre_name'];

$stmt = $pdo->prepare('SELECT * FROM genres WHERE genre_name = ?');
$stmt->execute([$genre_name]);
$genre = $stmt->fetch();

if ($genre) {
    header('Location: indexTest.php?error=Genre already exists');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO genres (genre_name) VALUES (?)');
$stmt->execute([$genre_name]);
header('Location: indexTest.php');
exit;
?>