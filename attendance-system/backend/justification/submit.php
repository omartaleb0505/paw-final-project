<?php
require_once '../student/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $course_id = $_POST['course_id'] ?? '';
    $reason = $_POST['reason'] ?? '';

    if (empty($student_id) || empty($course_id) || empty($reason) || !isset($_FILES['file'])) {
        echo json_encode(['status'=>'error','message'=>'All fields are required.']);
        exit;
    }

    $file = $_FILES['file'];
    $upload_dir = '../upload/';
    $file_name = time() . '_' . basename($file['name']);
    $file_path = $upload_dir . $file_name;

    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        try {
            $stmt = $conn->prepare("INSERT INTO justifications (student_id, course_id, reason, file_path, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt->bind_param("iiss", $student_id, $course_id, $reason, $file_path);

            if ($stmt->execute()) {
                echo json_encode(['status'=>'success','message'=>'Justification submitted.']);
            } else {
                echo json_encode(['status'=>'error','message'=>'Failed to submit justification.']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
        }
    } else {
        echo json_encode(['status'=>'error','message'=>'File upload failed.']);
    }

} else {
    echo json_encode(['status'=>'error','message'=>'Invalid request.']);
}
?>
