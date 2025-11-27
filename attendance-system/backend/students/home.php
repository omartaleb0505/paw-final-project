<?php
session_start();
require_once '../db.php'; 

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../backend/auth/login.php");
    exit;
}

echo "<h2>Bienvenue, " . $_SESSION['fullname'] . " !</h2>";
echo "<h3>Vos cours et présence :</h3>";

$student_id = $_SESSION['user_id'];


$stmt = $pdo->prepare("
    SELECT c.id AS course_id, c.name AS course_name, g.name AS group_name
    FROM courses c
    JOIN users_courses uc ON c.id = uc.course_id
    JOIN groups g ON c.group_id = g.id
    WHERE uc.user_id = ?
");
$stmt->execute([$student_id]);
$courses = $stmt->fetchAll();

if(!$courses) {
    echo "<p>Vous n'êtes inscrit à aucun cours pour l'instant.</p>";
} else {
    foreach($courses as $course) {
        echo "<h4>Cours: " . $course['course_name'] . " | Groupe: " . $course['group_name'] . "</h4>";

         
        $stmt2 = $pdo->prepare("
            SELECT s.date, ar.status
            FROM attendance_sessions s
            LEFT JOIN attendance_records ar 
            ON s.id = ar.session_id AND ar.student_id = ?
            WHERE s.course_id = ?
            ORDER BY s.date ASC
        ");
        $stmt2->execute([$student_id, $course['course_id']]);
        $sessions = $stmt2->fetchAll();

        if(!$sessions) {
            echo "<p>Aucune session pour ce cours.</p>";
        } else {
            echo "<ul>";
            foreach($sessions as $session) {
                echo "<li>Date: " . $session['date'] . " | Présence: " . ($session['status'] ?? 'absent') . "</li>";
            }
            echo "</ul>";
        }
    }
}
?>
