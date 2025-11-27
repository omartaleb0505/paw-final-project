<?php
require_once '../student/db.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

try {
    $result = $conn->query("SELECT username,email FROM users WHERE role='student'");
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1','Username');
    $sheet->setCellValue('B1','Email');
    $rowNum = 2;

    while($row = $result->fetch_assoc()){
        $sheet->setCellValue('A'.$rowNum, $row['username']);
        $sheet->setCellValue('B'.$rowNum, $row['email']);
        $rowNum++;
    }

    $writer = new Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="students.xlsx"');
    $writer->save('php://output');

} catch(Exception $e){
    echo "Error: ".$e->getMessage();
}
?>
