<?php 
    require_once(__DIR__ . '/../drawables/firstpage.draw.php');
    require_once(__DIR__ . '/../drawables/general.draw.php');
    require_once(__DIR__ . '/../action/check_session.php');

    if(!isLoggedIn()) {
        header('Location: /../viewer');
    }

    drawHeader('../css/firstpage.css');
    drawFirstpage();
    drawFooter();
?>