<?php
function getDbConnection() {
    $db = new PDO('sqlite:' . __DIR__ . '/../database/mydb.db');

    if ($db == null)
    throw new Exception('Database not initialized');

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $db;
}
?>