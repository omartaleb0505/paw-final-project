<?php
require_once '../student/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = $_POST['course_name'] ?? '';
    $group_name = $_POST['group_name'] ?? '';
    $professor_id = $_POST['professor_id'] ?? '';

    if (empty($course_name) || empty($group_name) || empty($professor_id)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO courses (name, `group`, professor_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $course_name, $group_name, $professor_id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Course created successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to create course.']);
        }

        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
