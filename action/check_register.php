<?php

require_once('../database/connect.php');
require_once('../action/check_session.php');

$db = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['firstName']) || !isset($_POST['lastName']) || !isset($_POST['email']) ||
!isset($_POST['pass']) || !isset($_POST['phone']) || !isset($_POST['username'])) {
    header('Location: /../viewer/index.php?id=register');
    exit();
}

$name = $_POST['firstName'] . ' ' . $_POST['lastName'];
$email = $_POST['email'];
$pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
$phone = $_POST['phone'];
$username = $_POST['phone'];

$query = $db->prepare('INSERT INTO Account(name, email, password, phone, username) VALUES (?, ?, ?, ?, ?);');
$query->execute([$name, $email, $pass, $phone, $username]);

addMessage('success', 'You registred successfully');
header('Location: /../viewer/index.php');
exit();
?>