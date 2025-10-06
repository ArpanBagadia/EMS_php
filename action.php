<?php
session_start();
require 'config.php';

class employees
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function add_employee($name, $email, $phone, $department, $salary, $joining_date, $profile_image)
    {
        try {
            $stms = $this->conn->prepare("INSERT INTO employees (name, email, phone, department, salary, joining_date, profile_image) VALUES (?,?,?,?,?,?,?)");
            $stms->bind_param("ssisiss", $name, $email, $phone, $department, $salary, $joining_date, $profile_image);
            $stms->execute();
            $stms->close();

            setcookie("Last_employee_name", $name, time() + (86400 * 30), "/");
            header("Location: session.php");
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
    public function delete_data($id)
    {
        $stmt = $this->conn->prepare("SELECT profile_image FROM employees WHERE id = (?)");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $employee = $result->fetch_assoc();
        if ($employee) {
            $image_path = $employee['profile_image'];
            $s = $this->conn->prepare("DELETE FROM employees WHERE id=(?)");
            $s->bind_param("i", $id);
            $s->execute();
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
    }
    public function update_data($name, $email, $phone, $department, $salary, $joining_date, $profile_image, $id)
    {
        $stmt = $this->conn->prepare("UPDATE employees SET name=?, email=?, phone=?, department=?, salary=?, joining_date=?, profile_image=? WHERE id=?");
        $stmt->bind_param("ssisissi", $name, $email, $phone, $department, $salary, $joining_date, $profile_image, $id);
        $stmt->execute();
        $stmt->close();
    }
    public function add_log($action, $details)
    {
        $logfile = "logs/employee_log.txt";
        $time = date("Y-m-d h:i:s");
        $logentry = "[$time] $action - $details" . PHP_EOL;
        file_put_contents($logfile, $logentry, FILE_APPEND);
    }
    public function check_email_exists($email)
    {
        $stmt = $this->conn->prepare("SELECT id FROM employees WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $num_rows = $stmt->num_rows;
        $stmt->close();
        return $num_rows > 0;
    }
}
$e = new employees($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = intval($_POST['id']);
    $e->delete_data($id);
    $e->add_log("Delete", "Employee $id id");
    header("Location: index.php");
    exit();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = intval($_POST['id']);
    $_SESSION['employee_id'] = $id;
    header("Location: update.php");
    exit();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_final') {

    $id = intval($_POST['id']);
    $stmt = $conn->prepare("SELECT profile_image FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();
    $stmt->close();
    if (!$employee) {
        die("Employee not found.");
    }
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['number'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];
    $joining_date = $_POST['joining_date'];

    $profile_image = $employee['profile_image'];
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $profile_image = $target_file;
                if (file_exists($employee['profile_image'])) {
                    unlink($employee['profile_image']);
                }
            }
        }
    }
    $e->update_data($name, $email, $phone, $department, $salary, $joining_date, $profile_image, $id);
    $e->add_log("UPDATE", "Employee $name updated");
    header("Location: index.php");
} elseif ($_SERVER['REQUEST_METHOD'] === "POST") {
    try {
        if (empty($_POST['name']) || empty($_POST['email'])) {
            throw new Exception("Error: Name and email are required fields.");
        }
        $email = $_POST['email'];
        if ($e->check_email_exists($email)) {
            throw new Exception("Error: The email address '{$email}' is already in use. Please use a different one.");
        }
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            echo "File is an image - " . $check["mime"] . ".";
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }
        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $phone = $_POST['number'];
                $department = $_POST['department'];
                $salary = $_POST['salary'];
                $joining_date = $_POST['joining_date'];
                $profile_image = $target_file;

                $e->add_employee($name, $email, $phone, $department, $salary, $joining_date, $profile_image);
                $e->add_log("ADD", "Employee $name added");
                header("Location: index.php");
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    } catch (Exception $e) {
        echo $e->getMessage();
        echo "<br><br><a href='add_employee.php'>Go to employee page</a>";
    }
} else {
    echo "do something wrong";
}
?>