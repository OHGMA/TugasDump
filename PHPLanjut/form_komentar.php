<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Komentar</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        Nama: <input type="text" name="name"> <br>
        E-mail: <input type="email" name="email"> <br>
        Komentar: <textarea name="comment" rows="5" cols="40" ></textarea> <br>
        <input type="submit" value="simpan">
        <input type="reset" value="bersihkan">
        
    </form>

    <?php
    $name = $email = $comment = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = bershikan_input($_POST["name"]);
        $email = bershikan_input($_POST["email"]);
        $comment = bershikan_input($_POST["comment"]);

        echo("Nama :".$name."<br>");
        echo("Email :".$email."<br>");
        echo("Komentar :".$comment."<br>");
        echo("<hr>");

    }

    function bershikan_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    ?>
</body>
</html>