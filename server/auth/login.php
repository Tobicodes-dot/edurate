<?php
session_start();
include "../config/db.php";

$db = new Database();
$conn = $db->connect();

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

try{
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){
        if(password_verify($password, $user['password'])){
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            header("Location: ../../public/dashboard/index.php");
            exit();
        }else{
            echo "Invalid password";
        }
    }else{
        echo "User not found";
    }
    
} catch(PDOException $e){
    echo "error logging in";
}
