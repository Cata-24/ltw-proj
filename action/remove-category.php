<?php
require_once('../database/connect.php');
require_once('../action/check_session.php');

if (!isLoggedIn()) {
    header('Location: ../viewer/firstpage.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);


    if (!empty($name)) {
        $db = getDbConnection();

        $stmt = $db->prepare("SELECT COUNT(*) FROM Category WHERE name = :name");
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        $exists = $stmt->fetchColumn();

        if ($exists > 0) {
            $stmt = $db->prepare("DELETE FROM Category WHERE name = :name");
            $stmt->bindParam(':name', $name);
            $stmt->execute();

            addMessage('success', 'Category removed successfully!');
        } else {
            addMessage('error', 'Category not found.');
        }

        header('Location: ../viewer/admin.php?select=category');
        exit();
    }
}

addMessage('error', 'Invalid category name.');
header('Location: ../viewer/admin.php?select=category');
exit();
