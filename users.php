<?php
include "conn.php";
session_start();
$user_id = $_SESSION['user'];

$users = mysqli_query($conn, "SELECT * FROM users WHERE id!='$user_id'");

while($row = mysqli_fetch_assoc($users)){
    echo $row['username'];

    echo " <a href='accept_friend.php?friend_id=".$row['id']."'>Add Friend</a><br>";
}
?>
