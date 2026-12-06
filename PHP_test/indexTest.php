<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$sql = "SELECT id, account_name FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InterSave | Test PHP</title>
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($user['account_name'] . ' (' . $user['id'] . ')'); ?>!</h1>
    <button onclick="window.location.href='logout.php'">Logout</button>
    <hr>
    <form action="addgenre.php" method="post">
        <input type="text" name="genre_name" placeholder="Game Genre Name">
        <input type="submit" value="Add Genre">
    </form>
    <hr>
    <form action="addgame.php" method="post" enctype="multipart/form-data">
        <input type="text" name="game_name" placeholder="Game Name">
        <input type="file" name="game_image" accept="image/*">
        <input type="text" name="game_description" placeholder="Game Description">
        <select name="genre_id[]" multiple>
            <?php
            include 'db.php';
            $conn = new mysqli($host, $user, $pass, $dbname);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            $sql = "SELECT id, genre_name FROM genres";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row["id"] . "'>" . $row["genre_name"] . "</option>";
                }
            }
            $conn->close();
            ?>
        </select>
        <input type="submit" value="Add Game">
    </form>
    <hr>
    <h2>Ajouter un ami</h2>
    <form action="addfriend.php" method="post">
        <input type="text" name="friend_name" placeholder="Friend's Name">
        <input type="submit" value="Add Friend">
    </form>
    <hr>
    <h2>Vos amis</h2>
    <?php
        if (isset($_GET['success']) && $_GET['success'] == 'friend_added') {
        echo '<p>Friend added successfully!</p>';
    } elseif (isset($_GET['error']) && $_GET['error'] == 'friend_not_found') {
        echo '<p>Friend not found. Please check the name and try again.</p>';
    } else {
        echo '';
    }

        $sql = "SELECT account_name FROM users WHERE id IN (SELECT id_user2 FROM friends WHERE id_user1 = ? AND state = 'accepted') OR id IN (SELECT id_user1 FROM friends WHERE id_user2 = ? AND state = 'accepted')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
        $friends = $stmt->fetchAll();
        if ($friends) {
            foreach ($friends as $friend) {
                echo "<li>" . htmlspecialchars($friend['account_name']) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>You have no friends yet.</p>";
        }
        echo '<hr>';
        echo "<h2> Vos demande d'ami en attente : </h2>";
        $sql = "SELECT id, account_name FROM users WHERE id IN (SELECT id_user1 FROM friends WHERE id_user2 = ? AND state = 'pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id']]);
        $pending_friends = $stmt->fetchAll();
        if ($pending_friends) {
            echo "<ul>";
            foreach ($pending_friends as $pending_friend) {
                echo "
                <form method='post' action='handlefriendrequest.php'>
                    <li>" . htmlspecialchars($pending_friend['account_name']) . "
                        <button type='submit' name='accept_friend' value='" . $pending_friend['id'] . "'>Accept</button>
                        <button type='submit' name='reject_friend' value='" . $pending_friend['id'] . "'>Reject</button>
                    </li>
                </form>";
            }
            echo "</ul>";
        } else {
            echo "<p>You have no pending friend requests.</p>";
        }
        echo '<hr>';
        echo "<h2> Vos demande d'ami envoyées : </h2>";
        $sql = "SELECT id, account_name FROM users WHERE id IN (SELECT id_user2 FROM
        friends WHERE id_user1 = ? AND state = 'pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id']]);
        $sent_friends = $stmt->fetchAll();
        if ($sent_friends) {
            echo "<ul>";
            foreach ($sent_friends as $sent_friend) {
                echo "
                <form method='post' action='handlefriendrequest.php'>
                    <li>
                        " . htmlspecialchars($sent_friend['account_name']) . " <button type='submit' name='cancel_friend' value='" . $sent_friend['id'] . "'>Cancel Request</button>
                    </li>
                </form>
                ";
            }
            echo "</ul>";
        } else {
            echo "<p>You have no sent friend requests.</p>";
        }
    ?>
    <hr>
    <h2>Enregistrer une save</h2>
    <form action='handlesaverequest.php' method='post' enctype='multipart/form-data'>
        <select name='game_id'>
            <?php
                include 'db.php';
                $conn = new mysqli($host, $user, $pass, $dbname);
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                $sql = "SELECT id, game_name FROM games";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row["id"] . "'>" . $row["game_name"] . "</option>";
                    }
                }
                $conn->close();
            ?>
        </select>
        <input type='text' name='save_name' placeholder='Save Name'>
        <input type='file' name='save_file' accept='.sav, .save, .dat, .json, .xml, .bin, .dat, .backup'>
        <button type='submit'>Enregistrer</button>
    </form>
    <hr>
    <h2>Vos saves</h2>
    <?php
        $sql= "SELECT saves.id, save_name, game_name FROM saves JOIN games ON saves.game_id = games.id WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id']]);
        $saves = $stmt->fetchAll();
        if ($saves) {
            echo "<form method='post' action='handlesaverequest.php'>
            <ul>";
            foreach ($saves as $save) {
                echo "<li>"
                    . htmlspecialchars($save['save_name']) . " (Game: ". htmlspecialchars($save['game_name']). ")
                    <button type='submit' name='save_id_dl' value='" . $save['id'] . "'>Download</button>
                    <button type='submit' name='save_id_del' value='" . $save['id'] . "'>Supprimer</button>
                </li>";
            }
            echo "</ul>
            </form>";
        } else {
            echo "<p>You have no saves yet.</p>";
        }
    ?>
    <hr>
    <h2>Partager une save avec un ami</h2>
    <form action='handlesaverequest.php' method='post'>
        <select name='save_id_share'>
            <?php
                include 'db.php';
                $conn = new mysqli($host, $user, $pass, $dbname);
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                $sql = "SELECT id, save_name FROM saves WHERE user_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_SESSION['user_id']]);
                $saves = $stmt->fetchAll();
                if ($saves) {
                    foreach ($saves as $save) {
                        echo "<option value='" . $save["id"] . "'>" . $save["save_name"] . "</option>";
                    }
                } else {
                    echo "<option value=''>No saves available</option>";
                }
                $conn->close();
            ?>
        </select>
        <select name='friend_id[]' multiple>
            <?php
                include 'db.php';
                $conn = new mysqli($host, $user, $pass, $dbname);
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                $sql = "SELECT id, account_name FROM users WHERE id IN (SELECT id_user2 FROM friends WHERE id_user1 = ? AND state = 'accepted') OR id IN (SELECT id_user1 FROM friends WHERE id_user2 = ? AND state = 'accepted')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
                $friends = $stmt->fetchAll();
                if ($friends) {
                    foreach ($friends as $friend) {
                        echo "<option value='" . $friend["id"] . "'>" . $friend["account_name"] . "</option>";
                    }
                } else {
                    echo "<option value=''>No friends available</option>";
                }
                $conn->close();
            ?>
        </select>
        <button type='submit'>Partager</button>
    </form>
    <hr>
    <h2>Vos saves partagées avec vous</h2>
    <?php
        echo '<form method="post" action="handlesaverequest.php">';
            $sql = "SELECT * FROM save_users JOIN saves ON save_id = saves.id JOIN games ON saves.game_id = games.id WHERE receiver_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_SESSION['user_id']]);
            $shared_saves = $stmt->fetchAll();
            if ($shared_saves) {
                echo "<ul>";
                foreach ($shared_saves as $shared_save) {
                    echo "<li>" . htmlspecialchars($shared_save['save_name']) . " (Game: " . htmlspecialchars($shared_save['game_name']) . ")
                    <input type='hidden' name='save_id_dl' value='" . $shared_save['save_id'] . "'>
                    <input type='hidden' name='uploader_id' value='" . $shared_save['user_id'] . "'>
                    <button type='submit'>Download</button>
                    </li>";
                }
                echo "</ul>";
            } else {
                echo "<p>You have no shared saves.</p>";
            }
        echo '</form>';
    ?>
</body>
</html>