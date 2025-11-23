<?php
include "conn.php";

$error = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)){
        $error = "All fields are required";
    } else {
        $query = "SELECT * FROM users WHERE email='$email' OR username='$email'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) == 1){
            $user = mysqli_fetch_assoc($result);
            
            if(password_verify($password, $user['password'])){
                session_start();
                $_SESSION['user'] = $user['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Wrong password";
            }
        } else {
            $error = "Account not found";
        }
    }
}
?>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1 class="logo">Facebook</h1>

    <div class="form-box">

        <?php if($error) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="email" placeholder="Email or Username">
            <input type="password" name="password" placeholder="Password">

            <button type="submit" name="login" class="btn">Login</button>
        </form>

        <a href="forgot_password.php" class="forgot-link">Forgot Password?</a><br>
        <a href="signup.php" class="createnew">Create new account</a>
    </div>
</div>

</body>
</html>
