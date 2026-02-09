<?php
$servername = "sql306.byethost33.com"; 
$username = "b33_40254395";       
$password = "3gtbhyvn";          
$dbname = "b33_40254395_base_reina"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
mysqli_set_charset($conn, "utf8mb4");
?>
