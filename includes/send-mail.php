<?php
header('Content-Type: application/json');
require_once '../src/PHPMailer-master/src/PHPMailer.php';
require_once '../src/PHPMailer-master/src/SMTP.php';
require_once '../src/PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $toEmail = $_POST['email'];
    $toName = $_POST['name'];
    $subject = $_POST['subject'];
    $htmlBody = $_POST['htmlBody'];
    $altBody = $_POST['altBody'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'co.2021.askale@bitwardha.ac.in';
        $mail->Password = 'tbjlyakzkucvmgov'; // Make sure this is an App Password!
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // ✅ Add this block to bypass SSL errors (for testing only!)
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->setFrom('co.2021.askale@bitwardha.ac.in', 'Aditya Kale');
        $mail->addAddress($toEmail, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags($htmlBody);

        $mail->send();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $mail->ErrorInfo]);
    }
}
