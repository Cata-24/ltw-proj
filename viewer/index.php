<?php 
    require_once(__DIR__ . '/../drawables/auth.draw.php');
    require_once(__DIR__ . '/../action/check_session.php');

    if (isLoggedIn()) {
        header("Location: /../viewer/firstpage.php");
        exit();
    }

    if (isset($_GET['id']) && $_GET['id'] === 'register') {
        drawAuth("register");
    } else {
        drawAuth("login");
    }
?>