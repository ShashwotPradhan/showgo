<?php
// db.php
function getDB() {
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "showgo";
    
    $conn = new mysqli($host, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
    
}
?>