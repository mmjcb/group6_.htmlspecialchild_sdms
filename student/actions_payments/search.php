<?php

require_once 'dbconn.php';
$conn = connectToDatabase(3307);

$keyword = $_GET['keyword'];

if ($keyword === '') {
    echo "Please enter a search keyword.";
    exit;
}

$stmt = $GLOBALS['conn']->prepare("
    SELECT * FROM payment 
    WHERE payment_date LIKE :keyword 
");
$stmt->execute([':keyword' => '%' . $keyword . '%']);
$results = $stmt->fetchAll();

if ($results) {
    echo '<table>
        <thead>
        <tr>
            <th>Payment ID</th>
            <th>Date of Payment</th>
            <th>Payment Amount</th>
            <th>Payment Method</th>
        </tr>
        </thead>';

    foreach ($results as $data) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($data['payment_id']) . '</td>';
        echo '<td>' . htmlspecialchars($data['payment_date']) . '</td>';
        echo '<td>' . htmlspecialchars($data['payment_amount']) . '</td>';
        echo '<td>' . htmlspecialchars($data['payment_method']) . '</td>';
//        echo '<td>' . htmlspecialchars($data['payment_refNum']) . '</td>';
    }
    echo '</tbody></table>';
} else {
    echo "No results found.";
}
?>