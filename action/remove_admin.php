<?php
require_once('../database/connect.php');
require_once('../action/check_session.php');

if (!isLoggedIn()) {
    header('Location: /../viewer');
    exit();
}

$db = getDbConnection();
$email = $_POST['email'] ?? null;

try {
    $stmt = $db->prepare('SELECT id FROM Account WHERE email = ?');
    $stmt->execute([$email]);
    $account = $stmt->fetch();

    if (!$account) {
        addMessage('error', 'User not found');
        header('Location: ../viewer/admin.php?select=promote');
        exit;
    }

    $accountID = $account['id'];

    $stmt = $db->prepare('SELECT * FROM Admin WHERE accountID = ?');
    $stmt->execute([$accountID]);
    if (!$stmt->fetch()) {
        addMessage('error', 'User is not an Admin');
        header('Location: ../viewer/admin.php?select=promote');
        exit;
    }

    $stmt = $db->prepare('DELETE FROM Admin WHERE accountID = ?');
    $stmt->execute([$accountID]);


    addMessage('success', 'Admin removed successfully.');
    header('Location: ../viewer/admin.php?select=promote');
    exit;

} catch (PDOException $e) {
    addMessage('error', 'Database error.');
    header('Location: ../viewer/admin.php?select=promote');
    exit;
}
?>


