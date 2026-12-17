<?php
include_once 'db.php';
include_once 'user.php';

session_start();

$logged_in = false;
if (isset($_SESSION['user'])) {
    $logged_in = $_SESSION['logged_in'] ?? false;
    $user = unserialize($_SESSION['user']);
}
?>
<html>
    <head>
        <title>Welcome!</title>
        <link rel="stylesheet" href="system.css">
    </head>
    <body>
<?php if ($logged_in): ?>
    <p>
        Hello <?= $user->email ?>
    </p>
    <p><a href="log-out.php">Log Out</a></p>
<?php else: ?>
    <div class="login">
        <a href="login.php">Log In</a>
    </div>
    <div class="sign-up">
        <a href="sign-up.php">Sign Up</a>
</div>

<?php endif; ?>
</body>
</html>