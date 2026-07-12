<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    // If user is not logged in → redirect to login page
    header("Location: login.php");
    exit();
}
?>