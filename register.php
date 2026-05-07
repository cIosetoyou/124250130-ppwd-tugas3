<?php
include 'koneksi.php';
if(isset($_GET['aksi']) && $_GET['aksi'] == 'signup'){
    mysqli_query($connect, "INSERT INTO user(username, email, password) VALUES ('{$_POST['username']}' , '{$_POST['email']}' , '{$_POST['password']}')" );
    header('Location: dashboard.php');
}
 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinemas</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body{
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--secondary-color);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="title">
            <h1>Cinemas</h1>
            <p>Find your world with unpredictable!</p>
        </div>

        <form action="register.php?aksi=signup" method="POST">
            <div class="input-form">
                <label for="username">Username</label>
                <input type="username" name="username"  placeholder="type your username">
            </div>
            <div class="input-form">
                <label for="email">Email Adress</label>
                <input type="email" name="email"  placeholder="type your email">
            </div>
            <div class="input-form">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="and then your password" required>
            </div>
            <button type="submit" name="submit"class="btn-submit">
                Sign Up
            </button>
            <p>Have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
    
</body>