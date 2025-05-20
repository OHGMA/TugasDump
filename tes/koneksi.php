<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', '3306');
define('DB_NAME', 'db_test');

class koneksi {
    // private $host = "localhost";
    // private $user = "root";
    // private $pass = "";
    // private $port = "3306";
    // private $db = "db";
    private $koneksi;

    public function __construct() {
        $this->koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        if (!$this->koneksi) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }
    }

    public function query($query) {
        $result = $this->koneksi->query($query);
        if (!$result) {
            die("Query gagal: " . $this->koneksi->error);
        }
        return $result;
    }
    public function close() {
        $this->koneksi->close();
    }
}