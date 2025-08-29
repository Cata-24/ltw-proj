<?php

    require_once('../database/connect.php');
    require_once('../action/aux_funcs.php');
    require_once('../action/check_session.php');

    function getPendingRequest($serviceId) {
        $userId = getUserId();

        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Payment
        WHERE userID = ? AND serviceID = ? AND status = \'pending\'');
        $query->execute(array($userId, $serviceId));

        if ($temp = $query->fetch()) {
            return new Request(
                $temp['id'],
                $temp['userID'],
                $temp['serviceID'],
                $temp['status'],
            );
        }
        return NULL;
    }
?>