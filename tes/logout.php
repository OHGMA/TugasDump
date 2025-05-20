<?php

session_start();

session_unset();
session_destroy();
echo "<h1>Anda telah logout</h1>";
echo "<h1>Anda akan dialihkan dalam 3 detik</h1>";
header("refresh:3;url=form.php");