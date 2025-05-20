<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: form.php");
    exit();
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
    <?php echo "<h1>Selamat datang,  {$_SESSION['username']}</h1>"; ?>
    <br>
    <a href="logout.php">Logout</a>
</body>
</html>
