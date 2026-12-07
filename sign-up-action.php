<?php

include_once "db.php";
include_once "user.php";

if (!isset($_POST["username"])) {
    header("location: /");
    exit();
}

$user = new User(
    $connection,
    $_POST["username"],
    $_POST["password"]
);

$user->insert();

echo "Account created successfully!";