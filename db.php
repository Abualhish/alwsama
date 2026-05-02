<?php
$conn = new mysqli("localhost", "root", "", "alwasama_db");
$conn->set_charset("utf8mb4");

if($conn->connect_error){
    die("DB ERROR");
}
?>