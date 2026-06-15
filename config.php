<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "im2_mutia";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>