<?php
$host = "localhost";
$dbname = "dbgrge9g2hfpgr";
$username = "ui7alfebhmgan";
$password = "zkkdt4wihpq5";
 
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}
?>
 
