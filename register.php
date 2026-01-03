<?php
require 'connect.php';
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$dob = $_POST['dob'];
$Email = $_POST['Email'];
$phonenum = $_POST['phonenum'];

$stmt = $conn->prepare("INSERT INTO registration(firstname, lastname, dob, Email, phonenum)
values(?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $firstname, $lastname, $dob, $Email, $phonenum );
$stmt->execute();
echo "Registration Successful....";
$stmt->close();
$conn->close();
?>