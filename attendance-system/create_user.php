<?php

require_once 'backend/db.php';


$username = "student1";                  
$password = password_hash("123456", PASSWORD_DEFAULT); 
$role = "student";                      
$fullname = "Mohamed Ali";              


$stmt = $pdo->prepare("INSERT INTO users (username, password, role, fullname, email) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$username, $password, $role, $fullname, $email]);

echo "Utilisateur créé avec succès !"; 
