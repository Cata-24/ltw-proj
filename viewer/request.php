<?php
    require_once(__DIR__ . '/../drawables/request.draw.php');
    require_once(__DIR__ . '/../drawables/general.draw.php');
    require_once(__DIR__ . '/../action/check_session.php');
    require_once(__DIR__ . '/../action/check_requests.php');
    require_once(__DIR__ . '/../action/aux_funcs.php');
    require_once('../database/services-class.php');
    require_once('../database/connect.php');

    if(!isLoggedIn()) {
        header('Location: /../viewer');
        exit();
    }

    if (!isset($_GET['action']) || !isset($_GET['objectID'])) {
        header('Location: /../viewer/firstpage.php');
        exit();
    }

    drawHeader('../css/request.css');
    $db = getDbConnection();

    $action = $_GET['action'];
    if ($action == 'add-request') {
        $serviceID = (int) $_GET['objectID'];
        $pending_request = getPendingRequest($serviceID);

        if ($pending_request == NULL) {
            drawRequest($action, getServiceById($serviceID));
        } else {
            drawRequest('follow-request', $pending_request);
        }
    } else if ($action = 'follow-request') {
        $requestID = $_GET['objectID'];
        $request = getRequestById($requestID);

        drawRequest($action, $request);
    }

    drawFooter();
?>