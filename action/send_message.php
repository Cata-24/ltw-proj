<?php
    require_once('../database/connect.php');
    require_once('../database/requests-class.php');
    require_once('../database/services-class.php');
    require_once('../action/check_session.php');
    require_once('../action/aux_funcs.php');

    if (!isLoggedIn()) {
        header('Location: /../viewer');
        exit();
    }

    if (!isset($_POST['msg']) || !isset($_POST['requestID']) || $_POST['msg'] == '') {
        http_response_code(400);
        exit;
    } else {
        $request = getRequestById($_POST['requestID']);
        $service = $request->getService();
        $user = getUserId();
        $msg = $_POST['msg'];

        if ($user == $service->owner) {
            $receiver = $request->userId;
        } else {
            $receiver = $service->owner;
        }

        $db = getDbConnection();
        $quer = $db->prepare('
            INSERT INTO Message (sender_id, receiver_id, request_id, content) VALUES
            (?, ?, ?, ?)');
        $quer->execute(array($user, $receiver, $request->id, $msg));
    }

    echo "success";
    exit;
?>