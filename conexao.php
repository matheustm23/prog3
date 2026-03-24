<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "gestao_veiculos";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>