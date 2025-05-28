<?php
require_once '../../dbconn.php';
$conn = connectToDatabase(3307);

// Ensure connection uses utf8mb4
$conn->exec("SET NAMES 'utf8mb4'");

$keyword = $_GET['keyword'] ?? '';
$keyword = "%$keyword%";

$stmt = $conn->prepare("
    SELECT 
        p.payment_id,
        p.payment_amount,
        p.payment_date,
        p.payment_method,
        s.first_name,
        s.last_name
    FROM payment p
    INNER JOIN lease l ON p.lease_id = l.lease_id
    INNER JOIN students s ON l.student_id = s.student_id
    WHERE 
        p.payment_id LIKE ? COLLATE utf8mb4_general_ci
        OR p.payment_method LIKE ? COLLATE utf8mb4_general_ci
        OR s.first_name LIKE ? COLLATE utf8mb4_unicode_ci
        OR s.last_name LIKE ? COLLATE utf8mb4_unicode_ci
        OR DATE_FORMAT(p.payment_date, '%b %d, %Y') LIKE ?
        OR CAST(p.payment_amount AS CHAR) LIKE ?
    ORDER BY p.payment_date DESC
");

$stmt->execute([$keyword, $keyword, $keyword, $keyword, $keyword, $keyword]);
$payments = $stmt->fetchAll();

if (empty($payments)) {
    echo '<tr><td colspan="5">No payments recorded yet.</td></tr>';
} else {
    foreach ($payments as $payment) {
        // Format date like "Dec 26, 2025"
        $formattedDate = date("M d, Y", strtotime($payment['payment_date']));
        // Format amount with peso sign ₱ and 2 decimals
        $formattedAmount = "₱" . number_format($payment['payment_amount'], 2);
        // Capitalize payment method
        $formattedMethod = ucfirst($payment['payment_method']);
        // Full student name
        $studentName = htmlspecialchars($payment['first_name'] . ' ' . $payment['last_name']);

        echo "<tr>
            <td data-label='Payment ID'>" . htmlspecialchars($payment['payment_id']) . "</td>
            <td data-label='Student'>" . $studentName . "</td>
            <td data-label='Date'>" . $formattedDate . "</td>
            <td data-label='Amount'>" . $formattedAmount . "</td>
            <td data-label='Method'>" . $formattedMethod . "</td>
        </tr>";
    }
}

?>
