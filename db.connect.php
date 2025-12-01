<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'todolist_db'; 

$mysqli = new mysqli($host, $user, $password, $dbname); 

if ($mysqli->connect_error) {
    die("Falha na conexão com o MySQLi: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>