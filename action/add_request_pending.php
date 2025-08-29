<?php
    require_once('../database/connect.php');
    require_once('../database/requests-class.php');
    require_once('../action/check_session.php');
    require_once('../action/check_requests.php');
    require_once('../action/aux_funcs.php');

    if(!isLoggedIn()) {
        header('Location: /../viewer');
        exit();
    }

    if (!isset($_GET['text']) || !isset($_GET['service'])) {
        header('Location: /../viewer/firstpage.php');
        exit();
    }

    if (getPendingRequest($_GET['service']) != NULL) {
        header('Location: ../viewer/firstpage.php');
        exit;
    }

    $text = $_GET['text'];
    $service = getServiceById($_GET['service']);
    $userID = getUserId();

    $db = getDbConnection();

    $query = $db->prepare('
    INSERT INTO Payment (userID, serviceID, status) VALUES
    (?, ?, ?)');
    $query->execute(array($userID, $service->id, 'pending'));

    $requestID = $db->lastInsertId();

    $query = $db->prepare('
    INSERT INTO Message (sender_id, receiver_id, request_id, content) VALUES
    (?, ?, ?, ?)');
    $query->execute(array($userID, $service->owner, $requestID, $text));

    header('Location: ../viewer/request.php?action=follow-request&objectID=' . $requestID);
    exit;
?>