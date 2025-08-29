<?php
    require_once('../action/check_session.php');
    require_once('../action/aux_funcs.php');
    require_once('../database/connect.php');
    require_once('../database/services-class.php');

    if(!isLoggedIn() || getRole() == 'freelancer') {
        header('Location: /../viewer/firstpage.php');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['serviceID'])) {
        $service = getServiceById($_POST['serviceID']);
        
        if ($service->owner == getUserId()) {
            $db = getDbConnection();
            $quer = $db->prepare('
            DELETE FROM Service WHERE id = ?;');
            $quer->execute(array($service->id));
        }
    }

    header('Location: ../viewer/freelancer-space.php?select=offer&freelancer=' . getUserId());
    exit();
?>