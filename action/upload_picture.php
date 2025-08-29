<?php

require_once('../database/connect.php');
require_once('../action/check_session.php');

if(!isLoggedIn()) {
    header('Location: /../viewer');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
 (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK)) {
    $file = $_FILES['profile_picture'];

    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!in_array($file['type'], $allowedTypes)) {
        addMessage('error', 'Invalid file type.');
        header('Location: /../viewer/profile.php');
        exit();
    }

    $targetDir = '../docs/';
    $safeName = 'pfp/' . getUserID() . "-pfp." . pathinfo($file['name'], PATHINFO_EXTENSION);
    $targetPath = $targetDir . $safeName;

    foreach (glob($targetDir . 'pfp/' . getUserID() . "-pfp.*") as $curFile) unlink($curFile);

    move_uploaded_file($file['tmp_name'], $targetPath);
}


$db = getDbConnection();

$update = $db->prepare('UPDATE Account
SET picture = ?
WHERE id = ?');

$update->execute(array($safeName, getUserId()));

header('Location: /../viewer/profile.php');

?>