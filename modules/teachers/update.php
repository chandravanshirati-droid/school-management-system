<?php
include "../../config/db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];

$sql = "UPDATE teachers SET
        name='$name',
        email='$email',
        phone='$phone',
        subject='$subject'
        WHERE id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: index.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
