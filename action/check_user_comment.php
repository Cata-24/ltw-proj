<?php

require_once('../database/connect.php');
require_once('../database/services-class.php');
require_once('../database/comments-class.php');
require_once('../action/check_session.php');
require_once('../action/aux_funcs.php');

if (!isset($_GET['service'])) exit;

$service = getServiceById($_GET['service']);
$userId = getUserId();

foreach ($service->getComments() as $comment) {
    if ($userId == $comment->userId) {
        echo 'true';
        exit;
    }
}

echo 'false';

?>