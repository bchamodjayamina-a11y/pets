<?php
// config.php
 $host = "localhost";
 $user = "root";      
 $pass = "";          // Leave this empty
 $db   = "pet_website";

 $conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>