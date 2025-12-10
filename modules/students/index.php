<?php include("../../partials/header.php"); ?>
<?php include("../../config/db.php"); ?>

<h2 style="padding:20px;">Students List</h2>

<form method="GET" style="margin:20px;">
    <input type="text" name="search" placeholder="Search student..."
        style="padding:8px; width:250px;"
        value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

    <button type="submit" style="padding:8px 15px;">Search</button>
</form>

<a href="add.php" style="padding:10px; background:#222; color:white; text-decoration:none; margin-left:20px;">
    + Add Student
</a>

<table border="1" cellpadding="10" style="margin:20px; width:95%;">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Class</th>
        <th>Section</th>
        <th>Admission No</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

<?php

// GET search value
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// If search is entered → filtering enabled
if ($search != '') {

    $sql = "SELECT * FROM students
            WHERE name LIKE '%$search%'
            OR email LIKE '%$search%'
            OR phone LIKE '%$search%'
            OR admission_no LIKE '%$search%'
            OR class LIKE '%$search%'
            OR section LIKE '%$search%'
            ORDER BY id DESC";

} else {

    // Default all students
    $sql = "SELECT * FROM students ORDER BY id DESC";
}

$res = mysqli_query($conn, $sql);

// Show result rows
while ($row = mysqli_fetch_assoc($res)) {

    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['class']}</td>
        <td>{$row['section']}</td>
        <td>{$row['admission_no']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['email']}</td>
        
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> | 
            <a href='delete.php?id={$row['id']}' style='color:red;'>Delete</a>
        </td>
    </tr>";
}

?>
</table>

<?php include("../../partials/footer.php"); ?>
