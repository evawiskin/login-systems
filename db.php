<?php

$hostname = "localhost";
$username = "root";
$password = "";
$dbname   = "user-logins";

$connection = mysqli_connect(
    $hostname,
    $username,
    $password,
    $dbname
);

if (!$connection) {
    die("Database connection not established");
}