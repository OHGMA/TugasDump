<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Cookie</title>
</head>
<body>
    <?php 
        $nim = '244311049';
        $name = 'Mohammad Hanif Huda Afrizal';

        setcookie("nim", $nim);
        setcookie("name", $name);


    if(isset($_COOKIE["nim"])) {
        echo "NIM: " . $_COOKIE["nim"] . "<br>";
    } else {
        echo "Cookie 'nim' tidak ditemukan.<br>";
    }

    if(isset($_COOKIE["name"])) {
        echo "Nama: " . $_COOKIE["name"] . "<br>";
    } else {
        echo "Cookie 'name' tidak ditemukan.<br>";
    }
    ?>


</body>
</html>