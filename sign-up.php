<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="system.css">
    </head>
    <body>
    <h1>Create Your Account</h1>
    <form action="sign-up-action.php" method="POST">
        <div class="form-group">
            <label for="email">Username</label>
            <input
                type="email"
                id="email"
                name="email"
                required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                minlength="8">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                required>
        </div>
        <button type="create-account">
            Sign Up
        </button>
    </form>
</body>
</html>