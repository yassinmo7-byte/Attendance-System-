<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
include("connection.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

   $stmt=$conn-> prepare("DELETE FROM student WHERE student_id = ?");
   $stmt-> bind_param("i",$id);
   $stmt->execute();


    if($stmt){
        header("Location: view_student.php");
    }else{
        echo "Error: ". mysqli_errno($conn);
    }
}
?>