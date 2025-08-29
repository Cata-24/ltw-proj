<?php

    require_once('../database/connect.php');
    require_once('../database/accounts-class.php');
    require_once('../database/services-class.php');
    require_once('../database/messages-class.php');

    Class Request {
        public $id;
        public $userId;
        public $serviceId;
        public $status;

        function __construct($id, $userId, $serviceId, $status) {
            $this->id = $id;
            $this->userId = $userId;
            $this->serviceId = $serviceId;
            $this->status = $status;
        }

        public function getService() {
            $db = getDbConnection();

            $query = $db->prepare('SELECT *
            FROM Service
            WHERE id = ?');
            $query->execute(array($this->serviceId));

            $temp = $query->fetch();
            return new Service(
                $temp['id'],
                $temp['name'],
                $temp['price'],
                $temp['description'],
                $temp['delTime'],
                $temp['owner'],
                $temp['categoryID']
            );
        }

        public function getUser() {
            $db = getDbConnection();

            $query = $db->prepare('SELECT *
            FROM Account
            WHERE id = ?');
            $query->execute(array($this->userId));

            $temp = $query->fetch();
            return new Account(
                $temp['email'],
                $temp['phone'],
                $temp['name'],
                $temp['id'],
                $temp['picture'],
                $temp['username']
            );
        }

        public function getMessages() {
            $db = getDbConnection();

            $query = $db->prepare('SELECT *
            FROM Message
            WHERE request_id = ?');
            $query->execute(array($this->id));

            $result = [];

            while ($message = $query->fetch()) {
                $result[] = new Message(
                    $message['id'],
                    $message['sender_id'],
                    $message['receiver_id'],
                    $message['request_id'],
                    $message['content']
                );
            }

            return $result;
        }
    };
?>