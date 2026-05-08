<?php
include 'koneksi.php';
$query = mysqli_query($connect, "SELECT * from user");
    session_start();
    $login_sukses = false;

if(isset($_GET['aksi']) && $_GET['aksi'] == 'login'){
    while ($user = mysqli_fetch_assoc($query)) {
        if($user['username'] == $_POST['username'] && $user['password'] == $_POST['password']){
            $_SESSION['userID'] = $user['userID'];
            $login_sukses = true;
            break;
        }
    }

    if($login_sukses){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Username atau password salah!";
    }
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

        <form action="login.php?aksi=login" method="POST">
            <div class="input-form">
                <label for="username">username</label>
                <input type="username" name="username"  placeholder="type your username">
            </div>
            <div class="input-form">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="and then your password" required>
            </div>
            <div class="remember">
                <input type="checkbox" name="rememberMe">
                <label for="rememberMe">Remember My Email</label>
            </div>
            <button type="submit" name="submit"class="btn-submit">
                Submit
            </button>
                        <p>create new account? <a href="register.php">Register</a></p>
        </form>
    </div>
    
</body>