<?php
require_once '../student/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studID = $_POST['student_id'] ?? '';

    if (!$studID) {
        echo json_encode(['status'=>'fail','msg'=>'Student ID required']);
        exit;
    }

    try {
        $qry = $conn->prepare("DELETE FROM users WHERE id=? AND role='student'");
        $qry->bind_param("i", $studID);

        if ($qry->execute()) {
            echo json_encode(['status'=>'ok','msg'=>'Student removed']);
        } else {
            echo json_encode(['status'=>'fail','msg'=>'Failed to remove student']);
        }

        $qry->close();
    } catch (Exception $e) {
        echo json_encode(['status'=>'fail','msg'=>$e->getMessage()]);
    }

} else {
    echo json_encode(['status'=>'fail','msg'=>'Invalid request']);
}
?>
