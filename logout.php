<?php
session_start();

$_SESSION = array();

session_destroy();

session_start();

$_SESSION['success'] = "Logout successful!";

header("Location: index.php");
exit();
?>