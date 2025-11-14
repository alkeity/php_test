<?php
// login and auth handle
    session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    if (strtoupper($_SERVER['REQUEST_METHOD']) === 'POST') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $token = $_POST['csrf_token'];

        // if ($token === $_SESSION['csrf_token']) {
            if ($username === 'student' && $password === 'php2025') {
                $_SESSION['user_id'] = 1;
                $userFile = 'users/1.txt';
                file_put_contents($userFile, "logged_in=1\n", FILE_APPEND);
                header("Location: profile.php");
                exit;
            }
        // }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="login.php" method="post">
        <div>
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" pattern="^\w+$" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        <input type="hidden" name="tkn" value="<?php echo $_SESSION['csrf_token'] ?>">
        <button type="submit">Login</button>
    </form>
</body>
</html>
