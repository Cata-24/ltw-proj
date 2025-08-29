<?php
    Class Comment {
        public $userId;
        public $serviceId;
        public $rating;
        public $text;

        function __construct($userId, $serviceId, $rating, $text) {
            $this->userId = $userId;
            $this->serviceId = $serviceId;
            $this->rating = $rating;
            $this->text = $text;
        }
    };
?>