<?php
session_start();
require_once '../db.php';  

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['fullname'] = $user['fullname'];

        
        if ($user['role'] == 'student') {
            header("Location: ../students/home.php");
        } elseif ($user['role'] == 'professor') {
            header("Location: ../professors/home.php");
        } else {
            header("Location: ../admin/home.php");
        }
        exit;
    } else {
        $error = "Nom d'utilisateur ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Login</title>
</head>
<body>
<h2>Connexion</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST" action="">
    <label>Nom d'utilisateur:</label><br>
    <input type="text" name="username" required><br><br>
    
    <label>Mot de passe:</label><br>
    <input type="password" name="password" required><br><br>
    
    <button type="submit">Se connecter</button>
</form>
</body>
</html>
