<?php 
include("../../partials/header.php"); 
include("../../config/db.php"); 
?>

<h2 style="padding:20px;">Add Class</h2>

<form method="POST" style="padding:20px;">
    <label>Class Name</label><br>
    <input type="text" name="class_name" required style="width:300px;"><br><br>

    <label>Section</label><br>
    <input type="text" name="section" required style="width:300px;"><br><br>

    <button type="submit" name="submit"
        style="padding:10px 20px; background:#222; color:white; border:none;">
        Add
    </button>
</form>

<?php
if (isset($_POST['submit'])) {

    $class_name = $_POST['class_name'];
    $section = $_POST['section'];

    // ---- FINAL FIXED QUERY ----
    $sql = "INSERT INTO classes (class_name, section) VALUES ('$class_name', '$section')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "<p style='color:red; padding:20px;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<?php include("../../partials/footer.php"); ?>
