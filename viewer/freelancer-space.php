<?php

require_once(__DIR__ . '/../drawables/freelancer.draw.php');
require_once(__DIR__ . '/../drawables/general.draw.php');
require_once('../database/services-class.php');
require_once('../database/connect.php');
require_once(__DIR__ . '/../action/check_session.php');

if(!isLoggedIn()) {
    header('Location: /../viewer');
}

$db = getDbConnection();

if (getRole() != 'freelancer') {
    header('Location: firstpage.php'); // trocar depois para o Tornar-se Freelancer (Nuno)
    exit();
}

if (!isset($_GET['freelancer'])) {
    header('Location:firstpage.php');
    exit();
}
$freelancer_id = $_GET['freelancer'];

if (!isset($_GET['select']) || ($_GET['select'] != "offer" && $_GET['select'] != "request" && $_GET['select'] != "add-offer" && $_GET['select'] != "profile")) {
    header('Location:freelancer-space.php?select=profile&freelancer=' . $freelancer_id);
    exit();
}

drawHeader("../css/freelancer_space.css");

$select = $_GET['select'];

$query = $db->prepare('SELECT *
FROM Freelancer F
JOIN Account A ON F.accountID = A.id
WHERE F.accountID = ?');
$query->execute(array($freelancer_id));
if ($freelancerTemp = $query->fetch()) {
    $freelancer = new Freelancer(
        $freelancerTemp['email'],
        $freelancerTemp['phone'],
        $freelancerTemp['name'],
        $freelancerTemp['id'],
        $freelancerTemp['picture'],
        $freelancerTemp['bio'],
        $freelancerTemp['username']);
} else {
    header('Location: firstpage.php');
    exit();
}

drawFreelancerSpace($select, $freelancer);
drawFooter();

?>