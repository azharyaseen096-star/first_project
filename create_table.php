<?php
include "db.php";

$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100)
)";

if (mysqli_query($conn, $sql)) {
    echo "Table Created Successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

?>