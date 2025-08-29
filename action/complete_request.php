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

    if (!isset($_POST['requestID'])) {
        http_response_code(400);
        exit;
    } else {
        $request = getRequestById($_POST['requestID']);
        $db = getDbConnection();
        $quer = $db->prepare('
        UPDATE Payment SET status = \'completed\' WHERE id = ?');
        $quer->execute(array($request->id));
    }
    echo "success";
    exit;
?>