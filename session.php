<?php

require 'config.php';

session_start();

$sql = "SELECT COUNT(*) AS employee_count FROM employees";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $employeeCount = $row["employee_count"];
} else {
    $employeeCount = 0;
}
header("Location: display.php");
?>