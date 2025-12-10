<?php
include "../../config/db.php";

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

// Fetch student data
$sql = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Student not found!");
}

$row = mysqli_fetch_assoc($result);
?>

<h2>Edit Student</h2>

<form action="update.php" method="POST">

    <!-- Hidden ID -->
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
    <br><br>

    <label>class:</label>
    <input type="text" name="class" value="<?php echo $row['class']; ?>">
    <br><br>

    <label>section:</label>
    <input type="text" name="section" value="<?php echo $row['section']; ?>">
    <br><br>

    <label>Admission No:</label>
    <input type="text" name="admission_no" value="<?php echo $row['admission_no']; ?>" required>
    <br><br>

    <label>email:</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
    <br><br>

    <label>phone:</label>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
    <br></br>
    
    <button type="submit">Update</button>
</form>
