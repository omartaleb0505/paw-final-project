<?php
require_once '../student/db.php';

try {
    $studentResult = $conn->query("
        SELECT s.id AS student_id, s.username AS student_name, 
               COUNT(a.id) AS total_sessions, 
               SUM(CASE WHEN a.status='present' THEN 1 ELSE 0 END) AS attended
        FROM users s
        LEFT JOIN attendance a ON s.id = a.student_id
        WHERE s.role='student'
        GROUP BY s.id, s.username
    ");

    $students = [];
    while($row = $studentResult->fetch_assoc()){
        $students[] = [
            'student_id' => $row['student_id'],
            'student_name' => $row['student_name'],
            'attendance_percent' => $row['total_sessions'] ? round(($row['attended']/$row['total_sessions'])*100,2) : 0
        ];
    }

    $courseResult = $conn->query("
        SELECT c.id AS course_id, c.name AS course_name, 
               COUNT(a.id) AS total_sessions, 
               SUM(CASE WHEN a.status='present' THEN 1 ELSE 0 END) AS attended
        FROM courses c
        LEFT JOIN attendance a ON c.id = a.course_id
        GROUP BY c.id, c.name
    ");

    $courses = [];
    while($row = $courseResult->fetch_assoc()){
        $courses[] = [
            'course_id' => $row['course_id'],
            'course_name' => $row['course_name'],
            'attendance_percent' => $row['total_sessions'] ? round(($row['attended']/$row['total_sessions'])*100,2) : 0
        ];
    }

    echo json_encode([
        'status'=>'success',
        'students'=>$students,
        'courses'=>$courses
    ]);

} catch(Exception $e){
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
?>
