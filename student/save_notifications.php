<?php
require_once '../student_session.php';
include '../dbconn.php';

session_start();
// Save preferences into session or DB
$email = isset($_POST['email']) ? 1 : 0;
$sms = isset($_POST['sms']) ? 1 : 0;
$inapp = isset($_POST['inapp']) ? 1 : 0;

$_SESSION['prefs'] = ['email' => $email, 'sms' => $sms, 'inapp' => $inapp];

$email = htmlspecialchars($_POST['email']);
$contact_number = htmlspecialchars(trim($_POST['contact_number']));
$student_id = htmlspecialchars(trim($_POST['student_id'] ?? ''));

// Run notification logic BEFORE redirect
$prefs = $_SESSION['prefs'];

// Email
if ($prefs['email']) {
    sendEmail($email, 'Payment Reminder', 'Please pay your rent before May 25.');
}

// SMS
if ($prefs['sms']) {
    sendSMS($contact_number, 'CTRL+Room: Rent due May 25. Don’t forget!');
}

// In-App
if ($prefs['inapp']) {
    sendInAppNotification($student_id, 'Rent is due soon. Please pay before May 25.');
}

// Redirect after processing
header('Location: settings.php?notif_success=1');
exit;


function sendEmail($to, $subject, $message) {
    $apiKey = 'SENDGRID_API_KEY';

    $emailData = [
        'personalizations' => [[ 'to' => [['email' => $to]] ]],
        'from' => ['email' => 'no-reply@ctrlroom.com'],
        'subject' => $subject,
        'content' => [[ 'type' => 'text/plain', 'value' => $message ]]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.sendgrid.com/v3/mail/send');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($emailData));
    curl_exec($ch);
    curl_close($ch);
}

function sendSMS($to, $message) {
    $sid = 'TWILIO_SID';
    $token = 'TWILIO_TOKEN';
    $from = 'TWILIO_PHONE';

    $url = "https://api.twilio.com/2010-04-01/Accounts/$sid/Messages.json";

    $data = [
        'From' => $from,
        'To' => $to,
        'Body' => $message
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_USERPWD, "$sid:$token");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_exec($ch);
    curl_close($ch);
}

function sendInAppNotification($studentId, $message) {
    global $conn;

    try {
        $stmt = $conn->prepare("INSERT INTO notifications (student_id, message, seen, sent_at) VALUES (?, ?, 0, NOW())");
        $stmt->execute([$studentId, $message]);
    } catch (PDOException $e) {
        error_log('In-app notification error: ' . $e->getMessage());
    }
}