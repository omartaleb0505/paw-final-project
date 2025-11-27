<?php
session_start();
require_once '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
    exit;
}

$student_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $session_id = $_POST['session_id'];
    $reason = $_POST['reason'];

    // رفع الملف إن وجد
    $file_path = null;
    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $filename = time() . "_" . $_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/$filename");
        $file_path = "uploads/$filename";
    }

   
    $stmt = $pdo->prepare("INSERT INTO justifications (student_id, session_id, reason, file_path) VALUES (?, ?, ?, ?)");
    $stmt->execute([$student_id, $session_id, $reason, $file_path]);

    $success = "تم إرسال التبرير بنجاح!";
}


$stmt2 = $pdo->prepare("
    SELECT s.id, s.date, c.name AS course_name 
    FROM attendance_sessions s
    JOIN courses c ON s.course_id = c.id
    LEFT JOIN justifications j ON s.id = j.session_id AND j.student_id = ?
    WHERE s.date <= CURDATE() AND j.id IS NULL
    ORDER BY s.date DESC
");
$stmt2->execute([$student_id]);
$sessions = $stmt2->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>إرسال تبرير الغياب</title>
</head>
<body>
<h2>إرسال تبرير غياب</h2>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <label>اختر الجلسة:</label><br>
    <select name="session_id" required>
        <?php foreach($sessions as $s): ?>
            <option value="<?= $s['id'] ?>"><?= $s['course_name'] ?> | <?= $s['date'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>سبب الغياب:</label><br>
    <textarea name="reason" required></textarea><br><br>

    <label>رفع ملف (اختياري):</label><br>
    <input type="file" name="file"><br><br>

    <button type="submit">إرسال التبرير</button>
</form>
</body>
</html>
