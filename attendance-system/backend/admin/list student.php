<?php
require_once '../student/db.php';

try {
    $result = $conn->query("SELECT id, username, email FROM users WHERE role='student'");
    $students = [];

    while($row = $result->fetch_assoc()){
        $students[] = $row;
    }

    echo json_encode(['status'=>'ok','students'=>$students]);
} catch(Exception $e){
    echo json_encode(['status'=>'fail','msg'=>$e->getMessage()]);
}
?>
