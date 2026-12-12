<?php
$servername = "sofiiaproject";
$username = "root";
$password = "";
$dbname = "tarilka_db";

//create connection
$conn = new mysqli($servername, $username, $password, $dbname);

//check connection
if($conn->connect_error){
    die("connection failed:" . $conn->connect_error);
}

?>