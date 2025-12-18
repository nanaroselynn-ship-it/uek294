<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Load main stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>

<!-- Add class for centered login layout -->
<body class="login-page">

<div class="login-container">
    <!-- Page title -->
    <h1>Login</h1>

    <!-- Login form -->
    <form method="POST" action="?controller=auth&action=authenticate">
        <!-- Username input -->
        <input type="text" name="username" placeholder="Username" required>

        <!-- Password input -->
        <input type="password" name="password" placeholder="Password" required>

        <!-- Submit button -->
        <button type="submit">Login</button>
    </form>

    <!-- Show error message if login failed -->
    <?php if (isset($_GET['error'])): ?>
        <div class="error">Login failed</div>
    <?php endif; ?>
</div>

</body>
</html>