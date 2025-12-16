<?php

$host = 'localhost';
$user = 'root';
$password = '123456';
$dbname = 'user_system';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>