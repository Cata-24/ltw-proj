<?php
    require_once(__DIR__ . '/../drawables/profile.draw.php');
    require_once(__DIR__ . '/../drawables/general.draw.php');
    require_once(__DIR__ . '/../action/check_session.php');
    require_once('../database/connect.php');
    require_once('../database/accounts-class.php');

    if(!isLoggedIn()) {
        header('Location: /../viewer');
    }

    $db = getDbConnection();

    $query = $db->prepare('SELECT *
    FROM Account
    WHERE id = ?');
    $query->execute(array(getUserId()));

    if ($account = $query->fetch()) {
        $user = new Account(
            $account['email'],
            $account['phone'],
            $account['name'],
            $account['id'],
            $account['picture'],
            $account['username']
        );
    } else {
        header('Location: /../viewer/firstpage.php');
        exit();
    }

    drawHeader('../css/profile.css');
    drawProfile($user);
    drawFooter();

?>