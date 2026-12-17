<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/user.php';

if (!isset($_POST["email"])) {
    header("location: /");
    exit();
}

$user = new User(
    $connection,
    $_POST["email"],
    $_POST["password"]
);

$user->insert();
echo "Account created successfully!";