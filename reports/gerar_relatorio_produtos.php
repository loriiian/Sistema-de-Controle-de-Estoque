<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    die("Acesso negado. Você precisa estar logado.");
}

require_once '../../config/database.php';
require_once '../lib/fpdf/fpdf.php';

try {
    $sql = "SELECT nome, codigo, quantidade_estoque, preco_venda FROM produtos ORDER BY nome ASC";
    $stmt = $pdo->query($sql);
    $produtos = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Erro ao consultar o banco de dados: " . $e->getMessage());
}

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 10, utf8_decode('Relatório de Produtos em Estoque'), 0, 1, 'C');
        $this->Ln(10);
    }
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(85, 7, 'Nome do Produto', 1, 0, 'L', true);
$pdf->Cell(30, 7, utf8_decode('Código'), 1, 0, 'L', true);
$pdf->Cell(30, 7, 'Quantidade', 1, 0, 'C', true);
$pdf->Cell(35, 7, utf8_decode('Preço (R$)'), 1, 1, 'R', true);
$pdf->SetFont('Arial', '', 10);

if ($stmt->rowCount() > 0) {
    foreach ($produtos as $produto) {
        $pdf->Cell(85, 7, utf8_decode(htmlspecialchars($produto['nome'])), 1);
        $pdf->Cell(30, 7, utf8_decode(htmlspecialchars($produto['codigo'])), 1);
        $pdf->Cell(30, 7, $produto['quantidade_estoque'], 1, 0, 'C');
        $pdf->Cell(35, 7, 'R$ ' . number_format($produto['preco_venda'], 2, ',', '.'), 1, 1, 'R');
    }
} else {
    $pdf->Cell(0, 10, 'Nenhum produto encontrado.', 1, 1, 'C');
}

$pdf->Output('I', 'relatorio_produtos.pdf');
exit;
?>