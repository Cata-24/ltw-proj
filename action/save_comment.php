<?php
    require_once('../database/connect.php');
    require_once('../action/check_session.php');

    if(!isLoggedIn() || !isset($_POST['text']) || !isset($_POST['rating']) || !isset($_POST['service'])) {
        exit;
    }

    $db = getDbConnection();

    $rating = $_POST['rating'];
    $text = $_POST['text'];
    $serviceId = $_POST['service'];

    $query = $db->prepare('
    INSERT INTO Review (userID, serviceID, rating, description)
    VALUES (?, ?, ?, ?)
    ');
    $query->execute(array(getUserId(), $serviceId, $rating, $text));
    
    
    addMessage('success', 'Review submitted successfully.');
    header("Location: ../pages/service.php?id=$serviceId");
?>