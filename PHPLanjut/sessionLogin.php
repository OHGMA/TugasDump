<?php
session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: dashboard.php");
    exit;
}

$valid_username = "admin";
$valid_password = "123";

$username = $password = "";
$usernameErr = $passwordErr = "";
$error = "";

function bersihkan_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (empty($_POST["username"])) {
            $usernameErr = "Masukkan username!";
        } else {
            $username = bersihkan_input($_POST["username"]);
        }

        if (empty($_POST["password"])) {
            $passwordErr = "Masukkan password!";
        } else {
            $password = bersihkan_input($_POST["password"]);
        }

        if (empty($usernameErr) && empty($passwordErr)) {
            if ($username === $valid_username && $password === $valid_password) {
                $_SESSION['login'] = true;
                $_SESSION['username'] = $username;
                header("Location: dashboard.php");
                exit;
            } else {
                throw new Exception("Username atau password salah!");
            }
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        .error {
            color: red;
            font-size: small;
        }
    </style>
</head>
<body>

<h2>Form Login</h2>

<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    Username: <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>">
    <br><span class="error"><?php echo $usernameErr; ?></span>
    <br><br>
    Password: <input type="password" name="password">
    <br><span class="error"><?php echo $passwordErr; ?></span>
    <br><br>
    <input type="submit" value="Login">
</form>

</body>
</html>