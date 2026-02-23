<?php
$servername = "localhost";   
$username   = "root";        
$password   = "";            
$dbname     = "society_security";  

$conn = new mysqli($servername, $username, $password, $dbname);

if(!$conn) 
{
    die("Connection failed: " . $conn->connect_error); 
} 
?>
