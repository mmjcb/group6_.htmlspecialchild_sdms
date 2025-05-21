<tr>
<!--    <td>--><?php //= htmlspecialchars($data['room_id']) ?><!--</td>-->
    <td><?= htmlspecialchars($data['student_id']) ?></td>
    <td><?= htmlspecialchars($data['first_name'] . ' ' . $data['last_name']) ?></td>
    <td><?= htmlspecialchars($data['lease_id']) ?></td>
    <td class="action-buttons">
        <a href="../actions_student/search.php?id=<?= urlencode($data['student_id']) ?>" title="View">
            <i class="fa-solid fa-eye"></i>
        </a>
        <a href="../actions_student/edit.php?id=<?= urlencode($data['student_id']) ?>" title="Edit">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
        <form action="../actions_student/delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');" style="display:inline;">
            <button type="submit" name="id" value="<?= htmlspecialchars($data['student_id']) ?>" title="Delete" style="background:none; border:none; padding:0; cursor:pointer;">
                <i class="fa-solid fa-trash"></i>
            </button>
        </form>
    </td>
</tr>
