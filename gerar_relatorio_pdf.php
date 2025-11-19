<?php
session_start();
include 'db_connect.php';          // conexão com o banco
require 'fpdf186/fpdf.php';        // biblioteca FPDF

// Somente ADMIN pode gerar relatório
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// ============================
//   BUSCAR DADOS NO BANCO
// ============================
// Mesmo espírito da listagem de atividades do painel_admin:
// nome do usuário, atividade e data
$sql = "SELECT u.nome, a.atividade, a.data
        FROM atividades a
        INNER JOIN usuarios u ON a.usuario_id = u.id
        ORDER BY u.nome ASC, a.data DESC";

$result = $conn->query($sql);

// ============================
//      GERAR PDF COM FPDF
// ============================
class PDF extends FPDF
{
    function Header()
    {
        // Título
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, utf8_decode('Relatório de Atividades'), 0, 1, 'C');

        // Subtítulo / Data
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 6, utf8_decode('Gerado em: ' . date('d/m/Y H:i')), 0, 1, 'R');
        $this->Ln(5);

        // Cabeçalho da tabela
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(60, 8, utf8_decode('Atleta'), 1, 0, 'L');
        $this->Cell(100, 8, utf8_decode('Atividade'), 1, 0, 'L');
        $this->Cell(30, 8, utf8_decode('Data'), 1, 1, 'C');
    }

    function Footer()
    {
        // Número da página
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

// Linhas da tabela
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $nome      = utf8_decode($row['nome']);
        $atividade = utf8_decode($row['atividade']);
        $data_fmt  = date('d/m/Y', strtotime($row['data']));

        // Células
        $pdf->Cell(60, 7, $nome, 1, 0, 'L');
        $pdf->Cell(100, 7, $atividade, 1, 0, 'L');
        $pdf->Cell(30, 7, $data_fmt, 1, 1, 'C');
    }
} else {
    // Sem atividades
    $pdf->Cell(0, 8, utf8_decode('Nenhuma atividade encontrada.'), 1, 1, 'C');
}

// Enviar o PDF para o navegador
$pdf->Output('I', 'relatorio_atividades.pdf');
exit;
