<?php
session_start();
require 'config.php';

if (!isset($_SESSION['employee_id'])) {
    die("No employee ID provided.");
}

$id = intval($_SESSION['employee_id']);

$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
$stmt->close();

if (!$employee) {
    die("Employee not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employee</title>
</head>

<body>
    <h2>Update Employee Details</h2>
    <form action="action.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update_final">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

        <input type="hidden" name="id" value="<?php echo $employee['id']; ?>">
        <b>Name : </b>
        <input type="text" id="name" name="name" value="<?php echo $employee['name']; ?>"><br><br>

        <b>Email : </b>
        <input type="email" id="email" name="email" value="<?php echo $employee['email']; ?>"><br><br>

        <b>Phone : </b>
        <input type="number" id="number" name="number" value="<?php echo $employee['phone']; ?>"><br><br>

        <b>Department : </b>
        <input type="text" id="department" name="department" value="<?php echo $employee['department']; ?>"><br><br>

        <b>Salary : </b>
        <input type="number" id="salary" name="salary" value="<?php echo $employee['salary']; ?>"><br><br>

        <b>Joining Date : </b>
        <input type="date" id="joining_date" name="joining_date"
            value="<?php echo $employee['joining_date']; ?>"><br><br>

        <b>Profile Image:</b>
        <input type="file" id="image" name="image"><br><br>

        <img src="<?php echo $employee['profile_image']; ?>" alt="Profile Image" height="100" width="150"><br><br>

        <input type="submit" value="Update Employee">
    </form>
</body>

</html>