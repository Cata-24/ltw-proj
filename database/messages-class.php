<?php

Class Message {
    public $id;
    public $sender_id;
    public $receiver_id;
    public $request_id;
    public $text;

    function __construct($id, $sender_id, $receiver_id, $request_id, $text) {
        $this->id = $id;
        $this->sender_id = $sender_id;
        $this->receiver_id = $receiver_id;
        $this->request_id = $request_id;
        $this->text = $text;
    }
}

?>