<?php
include "../../config/db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$admission_no = $_POST['admission_no'];
$class = $_POST['class'];
$section = $_POST['section'];

$sql = "INSERT INTO students (name, email, phone, admission_no, class, section)
        VALUES ('$name', '$email', '$phone', '$admission_no', '$class', '$section')";

if(mysqli_query($conn, $sql)){
    header("Location: index.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
