<?php
require_once('../database/connect.php');
require_once('check_session.php');

if (!isLoggedIn()) {
    header('Location: ../viewer');
    exit();
}


if (!isset($_POST['id'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['delTime'])) {
    addMessage('error', 'Missing data.');
    header('Location: ../viewer');
    exit();

}

if ($_POST['name'] == '' || $_POST['description'] == '') {
    addMessage('error', 'Name and description cannot be empty.');
    header('Location: ../viewer/service.php?serviceID=' . $_POST['id']);
    exit();
}

$serviceID = (int)$_POST['id'];
$name = trim($_POST['name']);
$description = trim($_POST['description']);
$price = floatval($_POST['price']);
$delTime = intval($_POST['delTime']);

$db = getDbConnection();


$query = $db->prepare('SELECT owner FROM Service WHERE id = ?');
$query->execute([$serviceID]);

$owner = $query->fetchColumn();


if ($owner === false || $owner != $_SESSION['userID']) {
    addMessage('error', 'You are not the owner of this service.');
    header('Location: ../viewer/service.php?serviceID=' . $serviceID);
    exit();
}


$updated = $db->prepare('UPDATE Service SET name = ?, description = ?, price = ?, delTime = ? WHERE id = ?');
$success = $updated->execute([$name, $description, $price, $delTime, $serviceID]);

if (!$success) {
    addMessage('error', 'Error updating service.');
    header("Location: ../viewer/service.php?serviceID=$serviceID");
    exit();
}



if (isset($_POST['delete_images'])) {
    foreach ($_POST['delete_images'] as $imgID) {
        $stmt = $db->prepare('SELECT extension FROM Service_img WHERE id = ? AND service_id = ?');
        $stmt->execute([$imgID, $serviceID]);
        $row = $stmt->fetch();

        if ($row) {
            $path = "../docs/service/{$serviceID}-img-{$imgID}.{$row['extension']}";
            if (file_exists($path)) {
                unlink($path);
            }

            $del = $db->prepare('DELETE FROM Service_img WHERE id = ? AND service_id = ?');
            $del->execute([$imgID, $serviceID]);
        }
    }
}



if (isset($_FILES['files']) && is_array($_FILES['files']['tmp_name'])) {
    foreach ($_FILES['files']['tmp_name'] as $index => $tmpName) {
        if ($_FILES['files']['error'][$index] !== UPLOAD_ERR_OK) continue;

        $fileType = mime_content_type($tmpName);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($fileType, $allowedTypes)) continue;

        $originalName = $_FILES['files']['name'][$index];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $insert = $db->prepare('INSERT INTO Service_img (service_id, extension) VALUES (?, ?)');
        $insert->execute([$serviceID, $ext]);
        $imgID = $db->lastInsertId();

        $targetPath = "../docs/service/{$serviceID}-img-{$imgID}.{$ext}";
        move_uploaded_file($tmpName, $targetPath);
    }
}

addMessage('success', 'Service updated successfully.');
header("Location: ../viewer/service.php?serviceID=$serviceID");
exit();
?>
