<?php
global $conn;
include '../../dbconn.php'; // adjust path as needed

$room_id = $_GET['room_id'] ?? '';
if (!$room_id) {
    echo "<p>No room_id provided.</p>";
    exit;
}

$stmt = $conn->prepare("SELECT bed_id, bed_status FROM bed WHERE room_id = ?");
$stmt->execute([$room_id]);
$beds = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Beds</title>
</head>
<body>

<h3>Room: <?= htmlspecialchars($room_id) ?></h3>

<?php if (empty($beds)): ?>
    <p>No beds found for this room.</p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
        <tr>
            <th>Bed Number</th>
            <th>Bed Status</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($beds as $bed): ?>
            <tr>
                <td><?= htmlspecialchars($bed['bed_id']) ?></td>
                <td><?= htmlspecialchars($bed['bed_status']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>
