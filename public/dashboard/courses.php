<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.html");
    exit();
}

$user_id = $_SESSION['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/output.css">
    <title>Courses | EduRate</title>
</head>
<body class="bg-[#c4372ffd]">
    <?php include "../components/sidebar.php"; ?>
    <main>
        <div class="rounded-3xl p-[4px]">
            <div class="bg-white rounded-3xl min-h-screen p-6 ml-[17.5rem]">
                <?php include "../components/header.php" ?>
                
            </div>
        </div>
    </main>
</body>
</html>