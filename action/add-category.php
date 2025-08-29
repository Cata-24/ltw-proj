<?php
require_once('../database/connect.php');
require_once('check_session.php');

session_start();

if (!isLoggedIn()) {
    header('Location: ../viewer/firstpage.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description'] ?? '');

    if (!empty($name)) {
        $db = getDbConnection();  

        $stmt = $db->prepare('SELECT COUNT(*) FROM Category WHERE name = ?');
        $stmt->execute([$name]);
        $exists = $stmt->fetchColumn();

        
        if ($exists == 0) {
            $stmt = $db->prepare('INSERT INTO Category (name, description) VALUES (?, ?)');
            $stmt->execute([$name, $description]);
            addMessage('success', 'Category added successfully!');
        } else {
            addMessage('error', 'Category already exists.');
        }

        header('Location: ../viewer/admin.php?select=category');
        exit();
    }
}

addMessage('error', 'Invalid category name.');
header('Location: ../viewer/admin.php?select=category');
exit();

