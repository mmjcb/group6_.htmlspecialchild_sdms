<?php
include 'dbconn.php';

$username = 'landlord123';
$new_password = 'admin';

$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

try {
    $stmt = $conn->prepare("UPDATE user SET password = :password WHERE username = :username");
    $stmt->bindParam(':password', $hashed_password);
    $stmt->bindParam(':username', $username);

    if ($stmt->execute()) {
        echo "Password updated successfully for user: $username";
    } else {
        echo "Failed to update password.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
