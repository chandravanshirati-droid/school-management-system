<?php
// modules/attendance/save.php
include("../../config/db.php");
session_start();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mark.php');
    exit;
}

// Inputs
$date = $_POST['date'] ?? date('Y-m-d');
$present_ids = $_POST['present'] ?? []; // array of student ids who are present

// Normalize date
$date = date('Y-m-d', strtotime($date));

// Get all student ids from students table
$all_ids = [];
$res = $conn->query("SELECT id FROM students");
if ($res) {
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    foreach ($rows as $r) $all_ids[] = (int)$r['id'];
}

// Start transaction
$conn->begin_transaction();

try {
    // Delete existing attendance for this date
    $del = $conn->prepare("DELETE FROM attendance WHERE date = ?");
    $del->bind_param("s", $date);
    $del->execute();
    $del->close();

    // Prepare insert statement
    $ins = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
    if (!$ins) throw new Exception("Prepare failed: " . $conn->error);

    foreach ($all_ids as $sid) {
        $status = in_array($sid, $present_ids) ? 'present' : 'absent';
        $ins->bind_param("iss", $sid, $date, $status);
        $ins->execute();
        if ($ins->errno) throw new Exception("Insert failed: " . $ins->error);
    }
    $ins->close();

    $conn->commit();

    // Redirect back to mark page with success message (optional)
    header('Location: mark.php?date=' . urlencode($date) . '&saved=1');
    exit;

} catch (Exception $e) {
    $conn->rollback();
    echo "<p style='color:red; padding:20px;'>Error saving attendance: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
