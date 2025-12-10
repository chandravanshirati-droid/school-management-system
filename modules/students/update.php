<?php
include "../../config/db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$admission_no = $_POST['admission_no'];
$class = $_POST['class'];
$section = $_POST['section'];

$sql = "UPDATE students SET 
        name='$name',
        email='$email',
        phone='$phone',
        admission_no='$admission_no',
        class='$class',
        section='$section'
        WHERE id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: index.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
