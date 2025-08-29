<?php
require_once('../action/check_session.php');
require_once('../database/connect.php');
require_once('../database/services-class.php');
require_once('../drawables/general.draw.php');
require_once('../action/aux_funcs.php');
require_once('../drawables/service.draw.php');

if(!isLoggedIn()) {
        header('Location: /../viewer');
        exit();
    }

if (!isset($_GET['serviceID'])) {
    header('Location: firstpage.php');
    exit();
}

$service = getServiceById($_GET['serviceID']);

if ($service) {
    if (getUserId() != $service->owner) {
        header('Location: firstpage.php'); 
        exit();
    }

    drawHeader("../css/edit_service.css");
    drawEditService($service);
} else {
    header('Location: firstpage.php');
    exit();
}
drawFooter();
?>


