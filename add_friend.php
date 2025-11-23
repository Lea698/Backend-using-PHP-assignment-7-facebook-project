<?php
include "conn.php";
session_start();

$user_id = $_SESSION['user'];
$friend_id = $_GET['friend_id'];

$query = "INSERT INTO friends (user_id, friend_id, status) VALUES ('$user_id', '$friend_id', 'pending')";
mysqli_query($conn, $query);

header("Location: users.php?msg=Request Sent");
?>
