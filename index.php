<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = trim($_POST["student_id"]);
    $name = trim($_POST["student_name"]);
    $status = trim($_POST["status"]);

    // ✅ validation
    if (empty($id) || empty($name) || empty($status)) {
        die("❌ Please fill all fields");
    }

    if (!filter_var($id, FILTER_VALIDATE_INT)) {
        die("❌ Invalid ID");
    }

    if (strlen($name) < 3) {
        die("❌ Name too short");
    }

    if (!in_array($status, ["present", "absent"])) {
        die("❌ Invalid status");
    }

    // 🔍 check
    $stmt = $conn->prepare("SELECT * FROM student WHERE student_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        if (isset($_POST['update'])) {
            
        
        $stmt = $conn->prepare("UPDATE student SET status = ? WHERE student_id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();

        
     } else {
        header("Location: view_student.php?msg=exists");
        exit;
     }

    } else {

        // 🟢 INSERT
        $stmt = $conn->prepare("INSERT INTO student (student_id, student_name, status)
                                VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $id, $name, $status);
        $stmt->execute();
        $stmt->close();
        
        header("Location: view_student.php?msg=added");
        exit;
        
    }
    header("Location: view_student.php");
    exit;
}
?>