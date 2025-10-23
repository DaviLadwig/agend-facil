<?php
require_once '../includes/db_connect.php';
require_once '../vendor/autoload.php'; // Certifique-se de ter o PHPSpreadsheet instalado

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Filtros
$filtro_status = $_GET['status'] ?? '';
$busca = $_GET['busca'] ?? '';

$query = "SELECT * FROM agendamentos WHERE 1";

if (!empty($filtro_status) && $filtro_status !== 'Todos') {
  $query .= " AND status='$filtro_status'";
}

if (!empty($busca)) {
  $busca_escapada = $conn->real_escape_string($busca);
  $query .= " AND (nome LIKE '%$busca_escapada%' OR data_agendamento LIKE '%$busca_escapada%')";
}

$query .= " ORDER BY data_agendamento DESC, hora ASC";

$result = $conn->query($query);

// Criar planilha
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Cabeçalhos
$sheet->fromArray(['ID', 'Nome', 'E-mail', 'Telefone', 'Data', 'Hora', 'Status', 'Observações'], NULL, 'A1');

$linha = 2;
while ($row = $result->fetch_assoc()) {
  $sheet->setCellValue("A$linha", $row['id']);
  $sheet->setCellValue("B$linha", $row['nome']);
  $sheet->setCellValue("C$linha", $row['email']);
  $sheet->setCellValue("D$linha", $row['telefone']);
  $sheet->setCellValue("E$linha", $row['data_agendamento']);
  $sheet->setCellValue("F$linha", $row['hora']);
  $sheet->setCellValue("G$linha", $row['status']);
  $sheet->setCellValue("H$linha", $row['observacoes']);
  $linha++;
}

// Estilo básico
foreach (range('A', 'H') as $col) {
  $sheet->getColumnDimension($col)->setAutoSize(true);
}
$sheet->getStyle('A1:H1')->getFont()->setBold(true);

// Exportar
$arquivo = 'agendamentos_' . date('Ymd_His') . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$arquivo\"");

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
