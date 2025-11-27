<?php
require_once '../student/db.php';

try {
    $result = $conn->query("SELECT c.id, c.name, c.`group`, u.username AS professor_name 
                            FROM courses c 
                            JOIN users u ON c.professor_id = u.id");

    $courses = [];
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }

    echo json_encode(['status' => 'success', 'courses' => $courses]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
