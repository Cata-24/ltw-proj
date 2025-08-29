<?php
    require_once('../database/connect.php');
    require_once('../database/requests-class.php');
    require_once('../action/check_session.php');
    require_once('../action/check_requests.php');
    require_once('../action/aux_funcs.php');

    if(!isLoggedIn()) {
        addMessage('error', 'Login to use that!');
        header('Location: /../viewer');
        exit();
    }

    if (!isset($_POST['name']) || !isset($_POST['desc']) || !isset($_POST['price'])
             || !isset($_POST['delivery-time']) || !isset($_POST['category'])) {
        header('Location: /../viewer/firstpage.php');
        exit();
    }

    if (getRole() != 'freelancer') {
        addMessage('error', 'You cannot use that functionality');
        header('Location: /../viewer/firstpage.php');
        exit();
    }

    $db = getDbConnection();
    $insert = $db->prepare('
    INSERT INTO Service (name, price, description, delTime, owner, categoryID) VALUES
    (?, ?, ?, ?, ?, ?)');
    $insert->execute(array($_POST['name'], (int) $_POST['price'], $_POST['desc'], $_POST['delivery-time'], getUserId(), $_POST['category']));

    $serviceID = $db->lastInsertId();

    foreach ($_FILES['files']['name'] as $index => $name) {
        $tmpn = $_FILES['files']['tmp_name'][$index];
        $extension = $_FILES['files']['type'][$index];

        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($extension, $allowedTypes)) {
            continue;
        }
        
        $quer = $db->prepare('INSERT INTO Service_img (service_id, extension) VALUES (?, ?)');
        $quer->execute(array($serviceID, pathinfo($name, PATHINFO_EXTENSION)));
        $imgID = $db->lastInsertId();
        
        $targetPath = '../docs/service/' . $serviceID . "-img-" . $imgID . "." . pathinfo($name, PATHINFO_EXTENSION);
        move_uploaded_file($tmpn, $targetPath);
    }

    addMessage('success', 'Service added successfully.');
    header('Location: ../viewer/service.php?serviceID=' . $serviceID);
    exit;
?>
