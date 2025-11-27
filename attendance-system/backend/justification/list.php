<?php
require_once '../student/db.php';

try {
    $result = $conn->query("SELECT j.id, j.student_id, u.username AS student_name, j.course_id, c.name AS course_name, j.reason, j.file_path, j.status 
                            FROM justifications j 
                            JOIN users u ON j.student_id = u.id 
                            JOIN courses c ON j.course_id = c.id");

    $justifications = [];
    while($row = $result->fetch_assoc()) {
        $justifications[] = $row;
    }

    echo json_encode(['status'=>'success','justifications'=>$justifications]);

} catch(Exception $e) {
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
?>
