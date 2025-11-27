<?php
require_once '../student/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userName = $_POST['username'] ?? '';
    $emailAddr = $_POST['email'] ?? '';
    $passWord = $_POST['password'] ?? '';
    $roleType = 'student';

    if (!$userName || !$emailAddr || !$passWord) {
        echo json_encode(['status'=>'fail','msg'=>'Missing fields']);
        exit;
    }

    $hashedPw = password_hash($passWord, PASSWORD_DEFAULT);

    try {
        $qry = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $qry->bind_param("ssss", $userName, $emailAddr, $hashedPw, $roleType);

        if ($qry->execute()) {
            echo json_encode(['status'=>'ok','msg'=>'Student added']);
        } else {
            echo json_encode(['status'=>'fail','msg'=>'Failed to add student']);
        }

        $qry->close();
    } catch (Exception $err) {
        echo json_encode(['status'=>'fail','msg'=>$err->getMessage()]);
    }

} else {
    echo json_encode(['status'=>'fail','msg'=>'Invalid request']);
}
?>
