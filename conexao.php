<?php
// Definir as credenciais de conexão
$host = 'localhost';     // Endereço do servidor
$usuario = 'root';       // Seu nome de usuário do banco de dados
$senha = '';             // Sua senha do banco de dados (em branco para XAMPP)
$banco = 'site';     // Nome do banco de dados

// Criando a conexão
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verificar se a conexão foi bem-sucedida
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Definir a codificação de caracteres para UTF-8 (importante para caracteres especiais)
$conn->set_charset("utf8");



?>
