<?php
require_once("db.php");


if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $error = [];

    $studentid = trim($_POST['studentid']);
    $name = trim($_POST['name']);
    $password = trim($_POST['password']);

    if($studentid == '' || $name == '' || $password == ''){
        $error[] = "Registration failed. All fields are required!";
    }

    if(!empty($error)){
        foreach($error as $err){
            echo $err;
        }
        exit;
    }else{
        $hashPass = password_hash($password, PASSWORD_BCRYPT);

        $stmt= $conn->prepare('INSERT INTO students (student_id, full_name, password_hash) VALUES(?,?,?)');
        $stmt->bind_param('sss', $studentid, $name, $hashPass);
        if($stmt ->execute()){
            echo "Registration Sucessful!";
            header("Location: login.php");
        }
        else{
            echo "Registration Failed!". $stmt->error;
        }

        $stmt->close();

    }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1>Register Account</h1>
        <form action="" method="POST">
            <label for="studentid">Student ID</label>
            <input type="text" name="studentid" id="studentid" placeholder="Enter your student ID">

            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your full name">

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter password">

            <button type="submit" name="submit">Register</button>
        </form>
    </div>
</body>
</html>
