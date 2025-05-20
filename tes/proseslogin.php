<?php

session_start();
include 'koneksi.php';

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Periksa apakah user ada di database
    $koneksi = new koneksi();
    $query = "SELECT * FROM user WHERE email='$email'";
    $statement = $koneksi->query($query);

    if ($statement && $statement->num_rows > 0) {
        $hasil = $statement->fetch_assoc();
        // if ($password == $hasil["password"]) {
        //     $_SESSION['username'] = $email;
        //     $_SESSION['password'] = $password;
        //     header('Location: profil.php');
        //     exit();
        // } else {
        //     echo 'Password salah!';
        // }
    } else {
        echo 'Email tidak terdaftar!';
    }
}