<?php

require_once('../database/connect.php');

    function generate_random_token() {
        return bin2hex(openssl_random_pseudo_bytes(32));
    }
    
    function login($user) {
        sessionStarted();
        $_SESSION['userID'] = $user->id;
        $_SESSION['username'] = $user->name;
        $_SESSION['email'] = $user->email;
        $_SESSION['phone'] = $user->phone;
        $_SESSION['csrf'] = generate_random_token();

        $db = getDbConnection();

        $query = $db->prepare('SELECT * FROM Freelancer
        WHERE accountID = ?
        ');

        $query->execute([$user->id]);
        if ($temp = $query->fetch()) {
            $_SESSION['role'] = 'freelancer';
        } else $_SESSION['role'] = 'user';

        $query = $db->prepare('SELECT *
        FROM Admin
        WHERE accountID = ?
        ');

        $query->execute([$user->id]);
        if ($temp = $query->fetch()) {
            $_SESSION['admin'] = true;
        } else $_SESSION['admin'] = false;
    }

    function logout() {
        sessionStarted();
        unset($_SESSION['userID']);
        unset($_SESSION['username']);
        unset($_SESSION['email']);
        unset($_SESSION['phone']);
        unset($_SESSION['role']);
        session_destroy();
    }

    function isLoggedIn() {
        sessionStarted();
        return isset($_SESSION['userID'], $_SESSION['username'], $_SESSION['email'], $_SESSION['phone'], $_SESSION['role']);
    }

    function getRole() {
        sessionStarted();
        return $_SESSION['role'];
    }

    function setRole($role) {
        sessionStarted();
        $_SESSION['role'] = $role;
    }

    function getUserId() {
        sessionStarted();
        return $_SESSION['userID'];
    }

    function isAdmin() {
        sessionStarted();
        return $_SESSION['admin'];
    }

    function addMessage($status, $content) {
        sessionStarted();
        if (!isset($_SESSION['messages'])) {
            $_SESSION['messages'] = [];
        }
        $_SESSION['messages'][] = [
            'status' => $status, // e.g. 'success', 'error', 'info'
            'content' => $content
        ];
    }

    function getMessages() {
        sessionStarted();
        $result = [];
        if (!empty($_SESSION['messages'])) {
            $result = $_SESSION['messages'];
        }
        disposeMessages();
        return $result;
    }
    
    function disposeMessages() {
        sessionStarted();
        unset($_SESSION['messages']);
    }

    function sessionStarted() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
?>