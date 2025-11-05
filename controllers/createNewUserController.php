<?php

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    die("Username ili password nisu setovani");
}

require_once "../models/User.php";

$user = new User();

if ($user->userExists($_POST['username'])) {
    die("Ovaj korisnik već postoji!");
}

$user->create($_POST['username'], $_POST['password']);



