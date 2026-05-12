<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "CRM";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully!";

?>