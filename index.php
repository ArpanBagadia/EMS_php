<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h2>Display Employee</h2>
    <button onclick="window.location.href='/PHP/EMS/export.php';">Export CSV</button>
    <br><br>
    <form method="get">
        <b>Search :</b>
        <input type="text" name="search" />
        <input type="submit" value="Submit" />
        <br><br>
    </form>
    <button onclick="window.location.href='/PHP/EMS/add_employee'">Add Employee</button><br>
    <?php
    $sortdate = isset($_GET['sortdate']) ? $_GET['sortdate'] : 'desc';
    $sortsalary = isset($_GET['sortsalary']) ? $_GET['sortsalary'] : 'desc';
    ?>
    <a href="?sortdate=<?php echo $sortdate === 'asc' ? 'desc' : 'asc'; ?>">
        Sort By Date
    </a>
    <br>
    <a href="?sortsalary=<?php echo $sortsalary === 'asc' ? 'desc' : 'asc'; ?>">
        Sort By Salary
    </a>

    <table border="2" cellpadding="10">
        <tr>
            <th>Profile Image</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Salary</th>
            <th>Joining Date</th>
            <th>Actions</th>
        </tr>
        <?php
        require 'config.php';   
        if (isset($_GET['search'])) {
            $search = $_GET['search'];
            $stms = $conn->prepare("SELECT * FROM employees WHERE name = ? OR department = ?");
            $stms->bind_param("ss", $search, $search);
            $stms->execute();
            $result = $stms->get_result();
        } elseif (isset($_GET['sortdate'])) {
            $sortdate = $_GET['sortdate'];
            $sql = "SELECT * FROM employees ORDER BY joining_date $sortdate";
            $result = $conn->query($sql);
        } elseif (isset($_GET['sortsalary'])) {
            $sortsalary = $_GET['sortsalary'];
            $sql = "SELECT * FROM employees ORDER BY salary $sortsalary";
            $result = $conn->query($sql);
        } else {
            $sql = "SELECT * FROM employees";
            $result = $conn->query($sql);
        }

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td><img src='" . $row['profile_image'] . "' alt='' height='100' width='150'></td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['phone'] . "</td>";
                echo "<td>" . $row['department'] . "</td>";
                echo "<td>" . $row['salary'] . "</td>";
                echo "<td>" . $row['joining_date'] . "</td>";
                echo "<td>";
                echo "<form action='action.php' method='post' onsubmit=\"return confirm('Are you sure you want to delete this employee?');\">
                        <input type='hidden' name='action' value='delete'>
                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                        <button type='submit'>Delete</button>
                    </form>";
                echo " <form action='action.php' method='post' onsubmit=\"return confirm('Are you sure you want to update this employee?');\">
                        <input type='hidden' name='action' value='update'>
                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                        <button type='submit'>Update</button>
                    </form>";
                echo "</td>";
                echo "</tr>";
            }
        }
        ?>
    </table>
</body>

</html>