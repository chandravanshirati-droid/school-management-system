<?php include("../../partials/header.php"); ?>
<?php include("../../config/db.php"); ?>

<h2 style="padding:20px;">Add Teacher</h2>

<form method="POST" style="padding:20px;">
    <label>Name</label><br>
    <input type="text" name="name" required style="width:300px;"><br><br>

    <label>Email</label><br>
    <input type="email" name="email" style="width:300px;"><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone" style="width:300px;"><br><br>

    <label>Subject</label><br>
    <input type="text" name="subject" style="width:300px;"><br><br>

    <button type="submit" name="submit" 
    style="padding:10px 20px; background:#222; color:white; border:none;">
        Add
    </button>
</form>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];

    $sql = "INSERT INTO teachers (name, email, phone, subject) 
            VALUES ('$name', '$email', '$phone', '$subject')";
    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}
?>

<?php include("../../partials/footer.php"); ?>
