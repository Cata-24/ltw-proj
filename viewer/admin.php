<?php
require_once('../drawables/admin.draw.php'); 
require_once(__DIR__ . '/../drawables/freelancer.draw.php');
require_once(__DIR__ . '/../drawables/general.draw.php');
require_once('../database/services-class.php');
require_once('../database/connect.php');
require_once(__DIR__ . '/../action/check_session.php');

if(!isLoggedIn()) {
    header('Location: /../viewer');
}

$db = getDbConnection();
$select = $_GET['select'] ?? 'dashboard';


drawHeader("../css/admin.css");




drawAdmin($select);
drawFooter();
?>