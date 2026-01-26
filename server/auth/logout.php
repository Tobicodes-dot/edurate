<?php
session_start();

if(isset($_SESSION['id'])){
    unset($_SESSION['id']);
    header("Location: ../../public/auth/login.html");
    exit();
}