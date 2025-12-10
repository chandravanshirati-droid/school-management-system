<?php include("../../partials/header.php"); ?>
<?php include("../../config/db.php"); ?>

<?php
$id = $_GET['id'];

$sql = "SELECT * FROM teachers WHERE id = $id";
$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($res);
?>

<h2 style="padding:20px;">Edit Teacher</h2>

<form method="POST" style="padding:20px;">
    <label>Name</label><br>
    <input type="text" name="name" value="<?php echo $data['name']; ?>" required style="width:300px;"><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?php echo $data['email']; ?>" style="width:300px;"><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone" value="<?php echo $data['phone']; ?>" style="width:300px;"><br><br>

    <label>Subject</label><br>
    <input type="text" name="subject" value="<?php echo $data['subject']; ?>" style="width:300px;"><br><br>

    <button type="submit" name="update" 
    style="padding:10px 20px; background:#222; color:white; border:none;">
        Update
    </button>
</form>

<?php
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];

    $sqlUpdate = "UPDATE teachers 
                  SET name='$name', email='$email', phone='$phone', subject='$subject' 
                  WHERE id=$id";
    mysqli_query($conn, $sqlUpdate);

    header("Location: index.php");
    exit();
}
?>

<?php include("../../partials/footer.php"); ?>
