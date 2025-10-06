<?php
require 'config.php';
$sql = "SELECT id,name,email,phone,department,salary,joining_date,created_at FROM employees";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="employee.csv"');
    $output = fopen("php://output", "w");
    fputcsv($output, ["Id", "Name", "Email", "Phone", "Department", "Salary", "Joining date", "Created at"]);
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
} else {
    echo "No stduent recosd";
}
?>