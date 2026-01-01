<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "herald_db";

$conn = new mysqli($host, $user, $pass, $db);
if(!$conn){
    die ("Connection Failed!". $conn->connect_error);
}
else{
    // echo "Connection Sucessful!";
}


?>