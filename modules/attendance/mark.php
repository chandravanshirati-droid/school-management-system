<?php
include("../../partials/header.php");
include("../../config/db.php");
session_start();

// Default date = today
$sel_date = $_GET['date'] ?? date('Y-m-d');
$class_id = $_GET['class_id'] ?? ''; // optional: filter by class

// Fetch classes (if you have classes table)
$classes = [];
$cls_res = $conn->query("SELECT id, class_name, section FROM classes ORDER BY class_name, section");
if ($cls_res) {
    while ($r = $cls_res->fetch_assoc()) $classes[] = $r;
}

// Fetch students (filter by class if provided)
if ($class_id) {
    // If your students table has class_id column:
    $stmt = $conn->prepare("SELECT id, name, admission_no FROM students WHERE class = ? OR class_id = ?");
    $stmt->bind_param("ss", $class_id, $class_id);
    $stmt->execute();
    $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $res = $conn->query("SELECT id, name, admission_no FROM students ORDER BY name");
    $students = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

// For convenience, get already-saved attendance for this date into an array
$saved = [];
$stmt2 = $conn->prepare("SELECT student_id, status FROM attendance WHERE date = ?".($class_id ? " AND class_id = ?" : ""));
if ($class_id) {
    $stmt2->bind_param("ss", $sel_date, $class_id);
} else {
    $stmt2->bind_param("s", $sel_date);
}
$stmt2->execute();
$res2 = $stmt2->get_result();
while ($row = $res2->fetch_assoc()) {
    $saved[$row['student_id']] = $row['status'];
}
$stmt2->close();
?>

<h2 style="padding:20px;">Mark Attendance — Date: <?php echo htmlspecialchars($sel_date); ?></h2>

<form method="get" style="padding:10px;">
    <label>Date: <input type="date" name="date" value="<?php echo htmlspecialchars($sel_date); ?>"></label>
    <label style="margin-left:20px;">Class:
        <select name="class_id">
            <option value="">-- All classes --</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php if($class_id==$c['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($c['class_name'].' '.$c['section']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit" style="margin-left:10px;">Show Students</button>
</form>

<form method="post" action="save.php" style="padding:20px;">
    <input type="hidden" name="date" value="<?php echo htmlspecialchars($sel_date); ?>">
    <input type="hidden" name="class_id" value="<?php echo htmlspecialchars($class_id); ?>">

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr><th>#</th><th>Admission No</th><th>Name</th><th>Present</th></tr>
        </thead>
        <tbody>
        <?php if (empty($students)): ?>
            <tr><td colspan="4">No students found.</td></tr>
        <?php else: $i=1; foreach ($students as $s): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($s['admission_no'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($s['name']); ?></td>
                <td style="text-align:center;">
                    <?php
                    // if saved and present -> checked, if saved absent -> unchecked
                    $checked = isset($saved[$s['id']]) && $saved[$s['id']] == 'present' ? 'checked' : '';
                    ?>
                    <input type="checkbox" name="present[]" value="<?php echo $s['id']; ?>" <?php echo $checked; ?>>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>

    <div style="margin-top:12px;">
        <button type="submit" style="padding:8px 14px;">Save Attendance</button>
        <a href="list.php?date=<?php echo urlencode($sel_date); ?>" style="margin-left:10px;">View Attendance for <?php echo htmlspecialchars($sel_date); ?></a>
    </div>
</form>

<?php include("../../partials/footer.php"); ?>
