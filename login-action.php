<?php
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/user.php';

if (!isset($_POST['email'], $_POST['password'])) {
    die("Please enter your email and password.");
}

$u = new User($connection, $_POST['email'], $_POST['password']);

$u->authenticate();

if ($u->is_logged_in()) {

    session_regenerate_id(true);

    $_SESSION['user_id'] = $u->id;
    $_SESSION['user_email'] = $u->email;
    $_SESSION['logged_in'] = true;

    header("Location: index.php");
    exit;

} else {
    echo "Could not log in with these credentials.";
}
?>