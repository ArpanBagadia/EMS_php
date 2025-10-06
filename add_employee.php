<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Employee Management System</h1>
    <h3>Add Employee</h3>
    <form method="post" action="action.php" enctype="multipart/form-data">
        <b>Name : </b>
        <input type="text" name="name" /><br><br>
        <b>Email : </b>
        <input type="email" name="email" /><br><br>
        <b>phone : </b>
        <input type="number" name="number" /><br><br>
        <b>Department : </b>
        <input type="text" name="department" /><br><br>
        <b>salary : </b>
        <input type="number" name="salary" /><br><br>
        <b>Joining date : </b>
        <input type="date" name="joining_date" /><br><br>
        <b>Profile image : </b>
        <input type="file" name="image" /><br><br>
        <input type="submit" value="Submit" />
    </form>
</body>

</html>