<?php
include_once '../../dbconn.php';

$keyword = $_GET["keyword"] . '%';

$stmt = $conn->prepare("
    SELECT 
        s.student_id, 
        s.first_name, 
        s.last_name, 
        l.lease_id
    FROM students s
    LEFT JOIN bed b ON b.student_id = s.student_id
    LEFT JOIN lease l ON s.student_id = l.student_id
    WHERE s.last_name LIKE :keyword OR s.first_name LIKE :keyword
");

$stmt->execute([
    ':keyword' => $keyword
]);

$results = $stmt->fetchAll();

if ($results) {
    include_once '../table/head.php'; // starts the table
    ob_start();
    foreach ($results as $data) {
        include '../views_student/search-results.php';
        echo ob_get_clean();
    }
    include_once '../table/tail.php'; // closes the table
} else {
    echo "<p>No results found.</p>";
}
