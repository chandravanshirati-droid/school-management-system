<?php include("../../partials/header.php"); ?>
<?php include("../../config/db.php"); ?>

<h2 style="padding:20px;">Class List</h2>

<a href="add.php" style="padding:10px; background:#222; color:white; text-decoration:none; margin-left:20px;">
    + Add Class
</a>

<table border="1" cellpadding="10" style="margin:20px; width:90%;">
    <tr>
        <th>ID</th>
        <th>Class Name</th>
        <th>Section</th>
        <th>Actions</th>
    </tr>

<?php
$sql = "SELECT * FROM classes";
$res = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($res)){
    echo "<tr>
        <td>".$row['id']."</td>
        <td>".$row['class_name']."</td>
        <td>".$row['section']."</td>
        <td>
            <a href='edit.php?id=".$row['id']."'>Edit</a> |
            <a href='delete.php?id=".$row['id']."' style='color:red;'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

<?php include("../../partials/footer.php"); ?>
