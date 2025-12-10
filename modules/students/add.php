<?php include("../../partials/header.php"); ?>
<?php include("../../config/db.php"); ?>

<h2 style="padding:20px;">Add Student</h2>

<form action="save.php" method="POST" style="padding:20px;">

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Class:</label><br>
    <input type="text" name="class" required><br><br>

    <label>Section:</label><br>
    <input type="text" name="section" required><br><br>

    <label>Admission No:</label><br>
    <input type="text" name="admission_no" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <button type="submit">Save Student</button>
</form>

<?php include("../../partials/footer.php"); ?>