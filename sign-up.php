<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="sign-up.css">
    </head>
    <body>
    <h1>Create Your Account</h1>
    <form action="sign-up-action.php" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input
                type="username"
                id="username"
                name="username"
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
        <button type="submit">
            Create Account
        </button>
    </form>
</body>
</html>