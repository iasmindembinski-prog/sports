<?php
require('fpdf186/fpdf.php'); // inclui a biblioteca
include "db_connect.php";

// Conexão com o banco de dados
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'site';

// Cria a conexão
$conn = new mysqli($host, $user, $pass, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die('Erro na conexão: ' . $conn->connect_error);
}

// Define o charset (para acentuação funcionar corretamente)
$conn->set_charset('utf8');

// Faz o SELECT na tabela usuarios
$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);

// Cria um novo objeto FPDF
$pdf = new FPDF();

// Adiciona uma página
$pdf->AddPage();

// Define a fonte (Arial, negrito, tamanho 18)
$pdf->SetFont('Arial', 'B', 18);

// Título
$pdf->Cell(0, 10, "Relatório de Usuários", 0, 1, 'C'); // Alinha o título ao centro
$pdf->Ln(10); // Adiciona uma linha em branco

// Verifica se retornou algum registro
if ($result->num_rows > 0) {
    // Define a fonte para o conteúdo da tabela (Arial, normal, tamanho 12)
    $pdf->SetFont('Arial', '', 12);

    // Cabeçalho da tabela
    $pdf->Cell(40, 10, 'ID', 1, 0, 'C');
    $pdf->Cell(60, 10, 'Nome', 1, 0, 'C');
    $pdf->Cell(80, 10, 'Email', 1, 1, 'C');
    
    // Percorre os resultados e imprime cada linha
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(40, 10, $row['id'], 1, 0, 'C');
        $pdf->Cell(60, 10, $row['nome'], 1, 0, 'C');
        $pdf->Cell(80, 10, $row['email'], 1, 1, 'C');
    }
} else {
    $pdf->Cell(0, 10, "Nenhum usuário encontrado.", 0, 1, 'C');
}

// Fecha a conexão
$conn->close();

// Gera a saída (mostra no navegador)
$pdf->Output();
?>
