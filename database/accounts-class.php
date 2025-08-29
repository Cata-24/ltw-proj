<?php

require_once('requests-class.php');

Class Account {
    public $email;
    public $phone;
    public $name;
    public $id;
    public $picture;
    public $username;
    
    public function __construct($email, $phone, $name, $id, $picture, $username) {
        $this->email = $email;
        $this->phone = $phone;
        $this->name = $name;
        $this->id = $id;
        $this->picture = $picture;
        $this->username = $username;
    }

    public function getMadeRequests() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT id, serviceID, userID, status
        FROM Payment
        WHERE userID = ?');
        $query->execute(array($this->id));

        $collection = [];
        while ($request = $query->fetch()) {
            $collection[] = new Request(
                $request['id'],
                $request['userID'],
                $request['serviceID'],
                $request['status'],
            );
        };

        return $collection;
    }
}

Class Freelancer extends Account{
    public $bio;

    public function __construct($email, $phone, $name, $id, $picture, $bio, $username) {
        parent::__construct($email, $phone, $name, $id, $picture, $username);
        $this->bio = $bio;
    }

    public function getSkills() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT C.name
        FROM Freelancer_skills F
        JOIN Category C ON F.categoryId = C.id
        WHERE F.freelancerId = ?');
        $query->execute([$this->id]);

        $skills = [];
        
        while ($skill = $query->fetch()) {
            $skills[] = $skill['name'];
        }

        return $skills;
    }

    public function getOffers() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT *
        FROM Service
        WHERE owner = ?');
        $query->execute(array($this->id));

        $collection = [];

        while ($service = $query->fetch()) {
            $collection[] = new Service(
                $service['id'],
                $service['name'],
                $service['price'],
                $service['description'],
                $service['delTime'],
                $service['owner'],
                $service['categoryID']
            );
        };

        return $collection;
    }

    public function getRequests() {
        $db = getDbConnection();

        $query = $db->prepare('SELECT P.id, P.serviceID, P.userID, P.status
        FROM Payment P
        JOIN Service S ON P.serviceID = S.id 
        WHERE S.owner = ?');
        $query->execute(array($this->id));

        $collection = [];
        while ($request = $query->fetch()) {
            $collection[] = new Request(
                $request['id'],
                $request['userID'],
                $request['serviceID'],
                $request['status'],
            );
        };

        return $collection;
    }
};

?>