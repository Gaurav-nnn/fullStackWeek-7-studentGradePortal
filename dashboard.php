<?php
session_start();

if(!isset($_SESSION['logged_in'])){

    header("Location: login.php");
    exit;
}

elseif(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true){

    if(isset($_POST['submit'])){
        
        header("Location: login.php");
        session_destroy();
    }
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <div class="dashboard-text">
            <h1>Welcome to Dashboard</h1>
            <p>You are successfully logged in!</p>
        </div>
        <form action="" method="POST">
            <button type="submit" name="submit" class="logout-btn">Log out</button>
        </form>
    </div>
</body>
</html>
