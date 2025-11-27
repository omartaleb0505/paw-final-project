<?php
require_once '../student/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'] ?? '';
    $course_name = $_POST['course_name'] ?? '';
    $group_name = $_POST['group_name'] ?? '';
    $professor_id = $_POST['professor_id'] ?? '';

    if (empty($course_id) || empty($course_name) || empty($group_name) || empty($professor_id)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("UPDATE courses SET name = ?, `group` = ?, professor_id = ? WHERE id = ?");
        $stmt->bind_param("ssii", $course_name, $group_name, $professor_id, $course_id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Course updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update course.']);
        }

        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
