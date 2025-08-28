<?php

$servername = "localhost";
$database = "tccofc";
$username = "root";
$password = "";

$con = mysqli_connect($servername, $username, $password, $database);

if (!$con) {
    die("Erro ao conectar com o banco de dados");
}