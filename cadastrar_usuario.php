<?php
include 'conexao.php';

// pegar JSON bruto
$data = json_decode(file_get_contents("php://input"), true);

$nome = $data['nome'];
$email = $data['email'];
$senha = $data['senha'];

$sql = "INSERT INTO usuarios (nome, email, senha)
        VALUES ('$nome', '$email', '$senha')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "ok", "msg" => "Usuário cadastrado"]);
} else {
    echo json_encode(["status" => "erro", "msg" => $conn->error]);
}
?>