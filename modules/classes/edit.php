<?php include("../../partials/header.php"); ?>
<?php include("../../config/db.php"); ?>

<?php
$id = $_GET['id'];

$sql = "SELECT * FROM classes WHERE id = $id";
$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($res);
?>

<h2 style="padding:20px;">Edit Class</h2>

<form method="POST" style="padding:20px;">
    <label>Class Name</label><br>
    <input type="text" name="class_name" value="<?php echo $data['class_name']; ?>" required style="width:300px;"><br><br>

    <label>Section</label><br>
    <input type="text" name="section" value="<?php echo $data['section']; ?>" required style="width:300px;"><br><br>

    <button type="submit" name="update" 
    style="padding:10px 20px; background:#222; color:white; border:none;">
        Update
    </button>
</form>

<?php
if(isset($_POST['update'])){
    $class_name = $_POST['class_name'];
    $section = $_POST['section'];

    $sqlUpdate = "UPDATE classes 
                  SET class_name='$class_name', section='$section' 
                  WHERE id=$id";
    mysqli_query($conn, $sqlUpdate);

    header("Location: index.php");
    exit();
}
?>

<?php include("../../partials/footer.php"); ?>
