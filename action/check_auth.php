<?php 
require_once('../database/connect.php');
require_once('../database/accounts-class.php');
require_once('./check_session.php');
$db = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['email']) || !isset($_POST['pass'])) {
    header('Location: /../viewer');
    exit();
}

$query = $db->prepare('
SELECT *
FROM Account
WHERE email = ?');

$query->execute([$_POST['email']]);


if ($account = $query->fetch()) {
    $raw_pass = $_POST['pass'];
    $hash_pass = $account['password'];

    if (!password_verify($raw_pass, $hash_pass)) {
        addMessage('error', 'Password is incorrect');
        header('Location: /../viewer');
        exit();
    }

    $user = new Account($account['email'],
    $account['phone'],
    $account['name'],
    $account['id'],
    $account['picture'],
    $account['username']
);
    addMessage('success', 'Login was successful!');
    login($user);
    header('Location:/../viewer/firstpage.php');
    exit();
}

addMessage('error', 'Account wasn\'t found');
header('Location: /../viewer');
exit();
?>