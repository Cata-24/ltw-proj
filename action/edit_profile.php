<?php
require_once('../database/connect.php');
require_once('check_session.php');

if (!isLoggedIn()) {
    header('Location: ../viewer/firstpage.php');
    exit();
}

if (!isset($_POST['name']) || !isset($_POST['username']) || !isset($_POST['email'])
        || !isset($_POST['password'])) {
        header('Location: /../viewer/firstpage.php');
        exit();
    }

$db = getDbConnection();

$id = getUserId();
$name = $_POST['name'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

if (!empty($password)) {
    $stmt = $db->prepare('UPDATE Account SET name = ?, username = ?, email = ?, password = ? WHERE id = ?');
    $stmt->execute([$name, $username, $email, $password, $id]);
} else {
    $stmt = $db->prepare('UPDATE Account SET name = ?, username = ?, email = ? WHERE id = ?');
    $stmt->execute([$name, $username, $email, $id]);
}

header('Location: ../viewer/profile.php');
exit();
