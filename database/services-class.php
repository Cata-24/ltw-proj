<?php
require_once('../database/accounts-class.php');
require_once('../database/comments-class.php');
require_once('../database/connect.php');

Class Service {
    public $id;
    public $name;
    public $price;
    public $description;
    public $delivTime;
    public $owner;
    public $category;

    function __construct($id, $name, $price, $description, $delivTime, $owner, $category) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
        $this->delivTime = $delivTime;
        $this->owner = $owner;
        $this->category = $category;
    }

    public function getRating() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT ROUND(AVG(rating), 1) as result FROM Review WHERE serviceID = ?');
        $query->execute([$this->id]);

        $res = $query->fetch();

        return $res && $res['result'] !== null ? $res['result'] : 0;
    }

    public function getFreelancer() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT * FROM Account WHERE id = ?');
        $query->execute([$this->owner]);

        $res = $query->fetch();
        return new Account(
            $res['email'],
            $res['phone'],
            $res['name'],
            $res['id'],
            $res['picture'],
            $res['username']
        );
    }

    public function getCategory() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT name FROM Category WHERE id = ?');
        $query->execute([$this->category]);

        $res = $query->fetch();
        return $res['name'];
    }

    public function getComments() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Review
        WHERE serviceId = ?');
        $query->execute(array($this->id));

        $result = [];

        while ($comment = $query->fetch()) {
            $result[] = new Comment(
                $comment['userID'],
                $comment['serviceID'],
                $comment['rating'],
                $comment['description']
            );
        }

        return $result;
    }

    public function gotUserRequest($userId) {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Review
        WHERE serviceId = ?');
        $query->execute(array($this->id));

        $result = [];

        while ($comment = $query->fetch()) {
            $result[] = new Comment(
                $comment['userID'],
                $comment['serviceID'],
                $comment['rating'],
                $comment['description']
            );
        }

        return $result;
    }

    public function getImages() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Service_img
        WHERE service_id = ?');
        $query->execute(array($this->id));

        $result = [];

        while ($img = $query->fetch()) {
            $result[] = new Image(
                $img['id'],
                $img['service_id'],
                $img['extension']
            );
        }

        return $result;
    }
}

Class Image {
    public $id;
    public $serviceId;
    public $extension;

    function __construct($id, $serviceId, $extension) {
        $this->id = $id;
        $this->serviceId = $serviceId;
        $this->extension = $extension;
    }
}

?>