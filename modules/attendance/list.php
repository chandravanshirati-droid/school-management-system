<?php
// modules/attendance/list.php
include("../../partials/header.php");
include("../../config/db.php");

$date = $_GET['date'] ?? date('Y-m-d');

$stmt = $conn->prepare("
    SELECT a.student_id, a.status, s.name, s.admission_no
    FROM attendance a
    LEFT JOIN students s ON s.id = a.student_id
    WHERE a.date = ?
    ORDER BY s.name
");
$stmt->bind_param("s", $date);
$stmt->execute();
$res = $stmt->get_result();
$rows = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<h2 style="padding:20px;">Attendance for <?php echo htmlspecialchars($date); ?></h2>
<p style="padding:0 20px;">
    <a href="mark.php?date=<?php echo urlencode($date); ?>">Back to Mark</a>
</p>

<table border="1" cellpadding="6" cellspacing="0" style="margin:0 20px;">
    <thead><tr><th>#</th><th>Admission No</th><th>Name</th><th>Status</th></tr></thead>
    <tbody>
    <?php if (empty($rows)): ?>
        <tr><td colspan="4">No attendance recorded for this date.</td></tr>
    <?php else: $i=1; foreach ($rows as $r): ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($r['admission_no']); ?></td>
            <td><?php echo htmlspecialchars($r['name']); ?></td>
            <td><?php echo htmlspecialchars(ucfirst($r['status'])); ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>

<?php include("../../partials/footer.php"); ?>
