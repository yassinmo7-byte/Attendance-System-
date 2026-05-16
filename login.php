<?php
session_start();
include("connection.php");

if ($_SERVER["REQUEST_METHOD"]=="POST") {

    $username = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if (empty($username) || empty($pass)) {
        die("FILL ALL FIELDS");
    }

    $stmt = $conn->prepare("SELECT id,password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        
        $user = $result->fetch_assoc();

        if (password_verify($pass, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];

            header("Location: view_student.php");
            exit;

        } else {
            header("Location: login.html? error=1");
            exit;
        }

    } else {
        echo "User not found";
        exit;
    }
}
?>