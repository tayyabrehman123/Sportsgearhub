<?php
$servername = "localhost";
$username = "root";
$password = "";
$db= "sportsgearlogin";

$conn = new mysqli("$servername", "$username", "$password", "$db");

if ($conn)
{
    echo " Connection Successful";
}

?>