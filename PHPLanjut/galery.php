<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .galeri {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .galeri img {
            width: 350px;
            height: 300px;
            object-fit: cover;
            border: 2px solid #ccc;
            border-radius: 8px;
            transition: 0.3s;
        }
    </style>
</head>
<body>
    <div class="galeri">
    <?php
    $filelist = glob("gambar/*{jpg,jpeg,png,gif}", GLOB_BRACE);
    foreach ($filelist as $filename) {
        if (is_file($filename)) {
            echo '<img src="' . $filename . '" alt="gambar">';
        }
    }
    ?>
    </div>
</body>
</html>