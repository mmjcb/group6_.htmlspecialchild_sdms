<?php
require_once '../../dbconn.php';
$conn = connectToDatabase(3307);

// Ensure connection uses utf8mb4
$conn->exec("SET NAMES 'utf8mb4'");

$keyword = $_GET['keyword'] ?? '';
$keyword = "%$keyword%";

// Search students with utf8mb4 collation for proper Unicode support
$stmt = $conn->prepare("
    SELECT 
        s.student_id, 
        s.first_name, 
        s.last_name, 
        b.room_id,
        l.lease_id
    FROM students s
    LEFT JOIN bed b ON b.student_id = s.student_id
    LEFT JOIN lease l ON s.student_id = l.student_id
    WHERE s.status = 'active'
    AND (
        s.student_id LIKE ? COLLATE utf8mb4_general_ci OR 
        s.first_name LIKE ? COLLATE utf8mb4_general_ci OR 
        s.last_name LIKE ? COLLATE utf8mb4_general_ci
    )
");


$stmt->execute([$keyword, $keyword, $keyword]);
$students = $stmt->fetchAll();

// Output results
if (empty($students)) {
    echo '<tr><td colspan="5" style="text-align:center;">No student record found.</td></tr>';
} else {
    foreach ($students as $student) {
        echo "<tr>
            <td data-label='Room ID'>" . htmlspecialchars($student['room_id'] ?? 'N/A') . "</td>
            <td data-label='Student ID'>" . htmlspecialchars($student['student_id']) . "</td>
            <td data-label='Student Name'>" . htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) . "</td>
            <td data-label='Lease ID'>" . htmlspecialchars($student['lease_id'] ?? 'N/A') . "</td>
            <td data-label='Actions' class='action-buttons'>
                <a href='views_student/view.php?id=" . urlencode($student['student_id']) . "'><i class='fa-solid fa-eye'></i></a>
                <a href='views_student/edit.php?id=" . urlencode($student['student_id']) . "'><i class='fa-solid fa-pen-to-square'></i></a>
                <form action='actions_student/delete.php' method='POST' onsubmit=\"return confirm('Are you sure you want to delete this student?');\" style='display:inline;'>
                    <button type='submit' name='id' value='" . htmlspecialchars($student['student_id']) . "' style='background:none; border:none; padding:0; cursor:pointer;'><i class='fa-solid fa-trash'></i></button>
                </form>
            </td>
        </tr>";
    }
}

?>
