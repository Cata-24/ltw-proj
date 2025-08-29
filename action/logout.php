<?php
  require_once('../action/check_session.php');
  logout();
  header('Location: ../viewer/index.php');
  exit();
?>