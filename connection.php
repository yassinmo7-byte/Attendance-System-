<?php
$db_server = "localhost";
$db_user   = "root";
$db_pass   = "";
$db_name   = "students";


mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    //echo  " <h1> You are connected To Database ✅ <br> <h1>";
 } catch (mysqli_sql_exception $e) {
    
    die("Connection failed: " . $e->getMessage());
}
?> 


