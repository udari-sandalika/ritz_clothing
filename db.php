<?php 
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "t&d_db";

    $connection = new mysqli($servername, $username, $password, $database);

    if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

?>