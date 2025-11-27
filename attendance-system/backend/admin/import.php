<?php
require_once '../student/db.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $fileTmp = $_FILES['file']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($fileTmp);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        foreach ($rows as $index => $row) {
            if ($index === 0) continue;
            $username = $row[0];
            $email = $row[1];
            $password = password_hash($row[2], PASSWORD_DEFAULT);
            $role = 'student';

            $stmt = $conn->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss",$username,$email,$password,$role);
            $stmt->execute();
            $stmt->close();
        }

        echo json_encode(['status'=>'ok','msg'=>'Students imported']);
    } catch(Exception $e) {
        echo json_encode(['status'=>'fail','msg'=>$e->getMessage()]);
    }
} else {
    echo json_encode(['status'=>'fail','msg'=>'No file uploaded']);
}
?>
