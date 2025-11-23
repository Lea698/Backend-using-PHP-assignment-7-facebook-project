<?php
session_start();

// Simulated Google login success
$_SESSION['user'] = "Google User";
header("Location: dashboard.php");
exit();
?>
