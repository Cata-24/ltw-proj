<?php
    require_once('../database/connect.php');
    require_once('../database/categories-class.php');
    require_once('../database/requests-class.php');
    
    function getCategories() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Category');
        $query->execute();

        $result = [];
        while ($category = $query->fetch()) {
            $result[] = new Category(
                $category['id'],
                $category['name']
            );
        }

        return $result;
    }

    function getCategoryById($id) {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Category
        WHERE id = ?');
        $query->execute(array($id));

        $category = $query->fetch();
        $result = new Category($category['id'], $category['name']);

        return $result;
    }

    function getUserById($id) {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Account
        WHERE id = ?');
        $query->execute(array($id));

        $user = $query->fetch();
        $result = new Account(
            $user['email'],
            $user['phone'],
            $user['name'],
            $user['id'],
            $user['picture'],
            $user['username']
        );

        return $result;
    }

    function getServiceById($id) {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Service
        WHERE id = ?');
        $query->execute(array($id));

        $service = $query->fetch();

        if (!$service) {
            return null;
        }

        $result = new Service(
            $service['id'],
            $service['name'],
            $service['price'],
            $service['description'],
            $service['delTime'],
            $service['owner'],
            $service['categoryID']
        );

        return $result;
    }

    function getRequestById($id) {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Payment
        WHERE id = ?');
        $query->execute(array($id));

        $temp = $query->fetch();
        $result = new Request(
            $temp['id'],
            $temp['userID'],
            $temp['serviceID'],
            $temp['status'],
        );

        return $result;
    }
?>