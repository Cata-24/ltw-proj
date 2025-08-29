<?php

require_once(__DIR__ . '/../drawables/category.draw.php');
require_once(__DIR__ . '/../drawables/general.draw.php');
require_once('../database/services-class.php');
require_once('../database/connect.php');
require_once(__DIR__ . '/../action/check_session.php');

if(!isLoggedIn()) {
    header('Location: /../viewer');
}

$db = getDbConnection();

if (!isset($_GET['category']) || (isset($_GET['category']) && ($_GET['category'] > 8 || $_GET['category'] < 1))) {
    header('Location:firstpage.php');
    exit();
}

$categoryID = (int) $_GET['category'];
$query = $db->prepare('SELECT *
FROM Service
WHERE categoryID = ?');
$query->execute(array($categoryID));

$services = array();

while ($service = $query->fetch()) {
    $services[] = new Service(
        $service['id'],
        $service['name'],
        $service['price'],
        $service['description'],
        $service['delTime'],
        $service['owner'],
        $service['categoryID']
    );
}

$query = $db->prepare('SELECT name FROM Category WHERE id = ?');
$query->execute([$_GET['category']]);
$temp = $query->fetch();

$category = $temp['name'];

drawHeader('../css/category.css');
drawCategory($category, $services);
drawFooter();

?>