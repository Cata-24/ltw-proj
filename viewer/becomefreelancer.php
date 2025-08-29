<?php

require_once(__DIR__ . '/../drawables/becomefreelancer.draw.php');
require_once(__DIR__ . '/../drawables/general.draw.php');
require_once('../database/connect.php');
require_once(__DIR__ . '/../action/check_session.php');


if(!isLoggedIn()) {
    header('Location: /../viewer');
}

$db = getDbConnection();

if (getRole() == 'freelancer') {
    header('Location: firstpage.php'); 
    exit();
}


drawHeader("../css/becomefreelancer.css");



drawBecomeFreelancer();
drawFooter();

?>