<?php

class DB {
    public $db;

    public function __construct()
    {
        $this->db = new PDO(dsn:"mysql:host=localhost;dbname=php27", username:"root", password:"");
    }
}

