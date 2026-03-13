<?php

$host = "localhost";
$user = "root";
$pass = "260908";
$db = "interclasse";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão");
}
