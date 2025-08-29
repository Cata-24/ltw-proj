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

    if (!isset($_POST['card-name']) || !isset($_POST['card-number']) || !isset($_POST['expiry'])
             || !isset($_POST['cvv']) || !isset($_POST['objectID']) || !isset($_POST['object-type'])) {
        header('Location: /../viewer/firstpage.php');
        exit();
    }

    $db = getDbConnection();
    $objectID = $_POST['objectID'];

    if ($_POST['object-type'] == 'Service') {
        $query = $db->prepare('
        INSERT INTO Payment (userID, serviceID, status) VALUES
        (?, ?, \'progress\')');
        $query->execute(array(getUserId(), $objectID));

        $requestID = $db->lastInsertId();
    } else if ($_POST['object-type'] == 'Request') {
        $query = $db->prepare('
        UPDATE Payment SET status = \'progress\' WHERE id = ?;');
        $query->execute(array($objectID));
        $requestID = $objectID;
    }

    header('Location: ../viewer/request.php?action=follow-request&objectID=' . $requestID);
    exit;
?>