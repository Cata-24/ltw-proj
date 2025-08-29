<?php
require_once('../database/connect.php');
require_once('../action/check_session.php');

if (!isLoggedIn()) {
    header('Location: /../viewer');
    exit();
}

sessionStarted();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bio']) && isset($_POST['skills'])) {
    $db = getDbConnection();

    $bio = $_POST['bio'];
    $skills = $_POST['skills'];
    $userID = getUserId();

    $quer = $db->prepare('
        UPDATE Freelancer SET bio = ? WHERE accountID = ?;');
    $quer->execute(array($bio, $userID));

    $quer = $db->prepare('
        DELETE FROM Freelancer_skills WHERE freelancerId = ?');
    $quer->execute(array($userID));
    $quer = $db->prepare('
        INSERT INTO Freelancer_skills (freelancerId, categoryId)
        VALUES (?, ?)
    ');
    foreach ($skills as $skill) {
        $quer->execute(array($userID, $skill));
    }

} else {
    http_response_code(400);
    exit;
}

echo json_encode(['success' => true]);
exit;

?>