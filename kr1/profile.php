<?php
    session_start();
    if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    if ($_SESSION['user_id'] != null) {
        $userFile = 'users/1.txt';
        $content = file_exists($userFile) ? file_get_contents($userFile) : '';
        echo "Привет, студент!";
        echo $content;
    }
    else {
        header("Location: login.php");
        exit;
    }
    ?>
</body>
</html>
