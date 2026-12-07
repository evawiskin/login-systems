<?php

$hostname = "localhost";
$username = "root";
$password = "";
$dbname   = "user-login";

$connection = mysqli_connect(
    $hostname,
    $username,
    $password,
    $dbname
);

if (!$connection) {
    die("Database connection not established");
}