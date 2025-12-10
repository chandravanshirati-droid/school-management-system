<?php
include "../../config/db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];

$sql = "INSERT INTO teachers (name, email, phone, subject)
        VALUES ('$name', '$email', '$phone', '$subject')";

if(mysqli_query($conn, $sql)){
    header("Location: index.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
