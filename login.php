<?php
session_start();
require_once("db.php");

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $student_id = trim($_POST['studentid']);
    $password = trim($_POST['Password']);

    if ($student_id === '' || $password === '') {
        die("All fields are required");
    }

    $stmt = $conn->prepare('SELECT password_hash FROM students WHERE student_id = ?');
    $stmt->bind_param('s', $student_id);
    $stmt->execute();

    // Get the result
    $stmt->bind_result($password_hash);
    if ($stmt->fetch()) {
        // Verify password
        if (password_verify($password, $password_hash)) {
            // Login successful
            $_SESSION['logged_in'] = true;

            // Redirect must be BEFORE any echo
            header("Location: dashboard.php");
            exit;
        } else {
            echo "Invalid password";
        }
    } else {
        echo "Student ID not found";
    }

    $stmt->close();
}

?>














<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1>Login</h1>
        <form action="" method="POST">
            <label for="studentid">Student ID</label>
            <input type="text" name="studentid" id="studentid" placeholder="Enter your student ID">

            <label for="Password">Password</label>
            <input type="password" name="Password" id="Password" placeholder="Enter password">

            <button type="submit" name="submit">Login</button>
        </form>
    </div>
</body>
</html>
