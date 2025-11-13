<?php
$servername = "localhost";
$username = "root"; // Alterar se necessário
$password = ""; // Alterar se necessário
$dbname = "amazontesanais";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $nome_loja = $_POST["nome_loja"];
    $descricao = $_POST["descricao"];

    $sql = "INSERT INTO comerciantes (nome, email, telefone, nome_loja, descricao) 
            VALUES ('$nome', '$email', '$telefone', '$nome_loja', '$descricao')";

    if ($conn->query($sql) === TRUE) {
        echo "Cadastro realizado com sucesso!";
    } else {
        echo "Erro: " . $conn->error;
    }
}

$conn->close();
?>
