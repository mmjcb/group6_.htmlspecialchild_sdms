<?php
include_once '../../dbconn.php';

$keyword = $_GET["keyword"] ?? '';
$keywordParam = '%' . $keyword . '%';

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
            s.last_name LIKE :keyword 
            OR s.first_name LIKE :keyword
            OR s.student_id LIKE :keyword
            OR l.lease_id LIKE :keyword
            OR b.room_id LIKE :keyword
        )
");

$stmt->execute([':keyword' => $keywordParam]);
$students = $stmt->fetchAll();

if ($students):
    foreach ($students as $student): ?>
        <tr>
            <td><?= htmlspecialchars($student['room_id']) ?></td>
            <td><?= htmlspecialchars($student['student_id']) ?></td>
            <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
            <td><?= htmlspecialchars($student['lease_id']) ?></td>
            <td class="action-buttons">
                <!-- ✅ Fixed relative paths -->
                <a href="actions_student/view.php?id=<?= urlencode($student['student_id']) ?>" title="View">
                    <i class="fa-solid fa-eye"></i>
                </a>
                <a href="views_student/edit.php?id=<?= urlencode($student['student_id']) ?>" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <form action="actions_student/delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');" style="display:inline;">
                    <button type="submit" name="id" value="<?= htmlspecialchars($student['student_id']) ?>" title="Delete" style="background:none; border:none; padding:0; cursor:pointer;">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach;
else:
    echo '<tr><td colspan="5">No results found.</td></tr>';
endif;
?>
