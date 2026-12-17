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
    <form action="login-action.php" method="POST">
        <div class="form-group">
            <label for="email">Email:</label>
            <input
                type="email"
                id="email"
                name="email"
                required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                minlength="8">
        </div>
        <button type="login">
            Login
        </button>
    </form>
</body>
</html>