<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="table.css">
</head>
<body>
    <div class="container">
        <a href="index.html" class="backbtn">Back to Registration Form</a>
        <h2>Registered Users</h2>
        <div class="table-responive">
    <table>
        <tr>
            <th>ID</th>
            <th>First name</th>
            <th>Last name</th>
            <th>Date of Birth</th>
            <th>Email</th>
            <th>Phonenum</th>
        </tr>
<?php include 'fetch.php';?>
    </table>
    </div>
</div>
</body>
</html>