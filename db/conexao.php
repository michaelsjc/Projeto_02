<?php
//   Variaveis de conexao para o banco de dados

// Configurações do banco de dados
$host = "10.68.45.25";
$usuario = "senac";
$senha = "senac123";
$banco = "atividades";

// Cria a conexão
// mysqli = bibloteca do PHP para acessar banco de dados
$conexao = mysqli_connect($host, $usuario, $senha, $banco);

// Verifica a conexão
if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}

?>


