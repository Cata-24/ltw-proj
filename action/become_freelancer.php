<?php
require_once('../database/connect.php'); 
require_once('../action/check_session.php');
require_once('../action/aux_funcs.php');

if(!isLoggedIn() || getRole() == 'freelancer') {
  header('Location: /../viewer/firstpage.php');
}

if (!isset($_POST['bio'])) { // ver como fazer com as mensagens de erro sobre isto
  header('Location: ../viewer/becomefreelancer.php');
  exit();
}

if (!isset($_POST['skills'])) { // ver como fazer com as mensagens de erro sobre isto
  header('Location: ../viewer/becomefreelancer.php');
  exit();
}

$db = getDbConnection();

$user_id = getUserId();
$bio = $_POST['bio'];
$skills = $_POST['skills'];

try {
  $stmt = $db->prepare('
    INSERT INTO Freelancer (accountID, bio)
    VALUES (?, ?)
  ');
  $stmt->execute([$user_id, $bio]);

  $stmt = $db->prepare('
    INSERT INTO Freelancer_skills (freelancerId, categoryId)
    VALUES (?, ?)
  ');
  foreach ($skills as $skill) {
    $stmt->execute([$user_id, $skill]);
  }

  setRole('freelancer');
  addMessage('success', 'You are now a freelancer');
  header('Location: /../viewer/freelancer-space.php?freelancer='. getUserId());
  exit();

} catch (PDOException $e) {
  die('Error submitting: ' . $e->getMessage());
}
