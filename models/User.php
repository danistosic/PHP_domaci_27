<?php

require_once "DB.php";

class User extends DB {
    public function userExists(string $username): bool
    {
        $stmt = $this->db->prepare(query: "SELECT * FROM users WHERE username = :name");
        $stmt->bindParam(param: ":name", var: $username);
        $stmt->execute();

        return $stmt->rowCount() >= 1;
    }

    public function create(string $username, string $password): void
    {
        $stmt = $this->db->prepare(query: "INSERT INTO users (username, password) VALUES (:name, :password)");
        $stmt->bindParam(param: ":name", var: $username);
        $stmt->bindParam(param: ":password", var: $password);
        $stmt->execute();
    }
}



