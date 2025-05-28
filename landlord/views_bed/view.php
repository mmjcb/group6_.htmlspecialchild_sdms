<?php
global $conn;
require_once '../../dbconn.php';
$conn = connectToDatabase(3307);

$room_id = $_GET['room_id'] ?? '';
if (!$room_id) {
    echo "<p class='error'>No room ID provided.</p>";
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
    <link rel="stylesheet" href="css/room.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
</head>
<body>

<h2>ROOM <?= htmlspecialchars($room_id) ?></h2>

<?php if (empty($beds)): ?>
    <p class="error">No beds found for this room.</p>
<?php else: ?>
    <div class="table-container">
        <table id="modal-beds-table" aria-label="Beds for Room <?= htmlspecialchars($room_id) ?>">
            <thead>
                <tr>
                    <th scope="col">Bed Number</th>
                    <th scope="col">Bed Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($beds as $bed): ?>
                    <tr>
                        <td data-label="Bed Number"><?= htmlspecialchars($bed['bed_id']) ?></td>
                        <td data-label="Bed Status"><?= htmlspecialchars($bed['bed_status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</body>
</html>
