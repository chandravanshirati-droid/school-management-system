<?php include("../../partials/header.php"); ?>
<?php include("../../config/db.php"); ?>

<h2 style="padding:20px;">Teachers List</h2>

<a href="add.php" style="padding:10px; background:#222; color:white; text-decoration:none; margin-left:20px;">
    + Add Teacher
</a>

<table border="1" cellpadding="10" style="margin:20px; width:90%;">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Subject</th>
        <th>Actions</th>
    </tr>

<?php
$sql = "SELECT * FROM teachers";
$res = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($res)){
    echo "<tr>
        <td>".$row['id']."</td>
        <td>".$row['name']."</td>
        <td>".$row['email']."</td>
        <td>".$row['phone']."</td>
        <td>".$row['subject']."</td>
        <td>
            <a href='edit.php?id=".$row['id']."'>Edit</a> |
            <a href='delete.php?id=".$row['id']."' style='color:red;'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

<?php include("../../partials/footer.php"); ?>
