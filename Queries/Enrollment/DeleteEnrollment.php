<?php
/**
 * Delete Enrollment Handler (Admin only)
 * Removes a student's enrollment from a subject
 */

require_once '../../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../Authentication/Login.php");
    exit();
}

$enrollment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($enrollment_id <= 0) {
    header("Location: EnrollStudent.php");
    exit();
}

// Delete enrollment record
$delete_sql = "DELETE FROM enrollment_records WHERE id = ?";
$delete_stmt = sqlsrv_query($conn, $delete_sql, array($enrollment_id));

if ($delete_stmt) {
    header("Location: EnrollStudent.php?deleted=1");
} else {
    header("Location: EnrollStudent.php?error=Failed to delete enrollment");
}

if (isset($delete_stmt)) sqlsrv_free_stmt($delete_stmt);
exit