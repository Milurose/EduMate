<?php


$host = 'localhost';
$user = 'root';
$password = '';
$database = 'edumate1';


$conn = new mysqli($host, $user, $password, $database);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>
