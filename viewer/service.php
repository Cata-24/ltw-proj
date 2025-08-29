<?php 
    require_once(__DIR__ . '/../drawables/service.draw.php');
    require_once(__DIR__ . '/../drawables/general.draw.php');
    require_once(__DIR__ . '/../action/check_session.php');
    require_once('../database/services-class.php');
    require_once('../database/connect.php');

    if(!isLoggedIn()) {
        header('Location: /../viewer');
        exit();
    }

    if (!isset($_GET['serviceID'])) {
        header('Location: /../viewer/firstpage.php');
        exit();
    }

    $serviceID = (int) $_GET['serviceID'];
    $db = getDbConnection();

    $query = $db->prepare('SELECT * FROM Service WHERE id = ?');
    $query->execute([$serviceID]);

    if ($temp = $query->fetch()) {
        $service = new Service(
            $temp['id'],
            $temp['name'],
            $temp['price'],
            $temp['description'],
            $temp['delTime'],
            $temp['owner'],
            $temp['categoryID']);
    } else {
        header('Location: /../viewer/firstpage.php');
        exit();
    }

    drawHeader('../css/service.css');
    drawService($service);
    drawFooter();
?>