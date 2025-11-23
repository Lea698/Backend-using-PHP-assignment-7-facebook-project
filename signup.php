<?php
include "conn.php";

$errors = [];

if(isset($_POST['signup'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    // Validation
    if(empty($username)) $errors[] = "Username is required";
    if(empty($email)) $errors[] = "Email is required";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";

    if(empty($password)) $errors[] = "Password is required";
    if(strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    if($password !== $confirm) $errors[] = "Passwords do not match";

    if(empty($errors)){
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, email, password)
                  VALUES ('$username', '$email', '$hash')";
        mysqli_query($conn, $query);

        header("Location: signin.php");
        exit();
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
        <h2>Create New Account</h2>

        <?php foreach($errors as $e) echo "<p class='error'>$e</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username">
            <input type="text" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <input type="password" name="confirm" placeholder="Confirm Password">
            <button type="submit" name="signup" class="btn">Sign Up</button>
        </form>

        <a href="signin.php" style="text-decoration: none; color:#36a420;">Already have an account?</a>
    </div>
</div>
</body>
</html>
