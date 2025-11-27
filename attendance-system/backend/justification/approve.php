<?php
require_once '../student/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $justification_id = $_POST['justification_id'] ?? '';

    if (empty($justification_id)) {
        echo json_encode(['status'=>'error','message'=>'Justification ID required.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("UPDATE justifications SET status='approved' WHERE id=?");
        $stmt->bind_param("i",$justification_id);

        if ($stmt->execute()) {
            echo json_encode(['status'=>'success','message'=>'Justification approved.']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to approve.']);
        }

        $stmt->close();
    } catch(Exception $e) {
        echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
    }

} else {
    echo json_encode(['status'=>'error','message'=>'Invalid request.']);
}
?>
