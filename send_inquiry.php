<?php
header("Content-Type: application/json");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/src/PHPMailer.php';
require __DIR__ . '/src/Exception.php';
require __DIR__ . '/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);
    exit;
}

$fullName = trim($_POST["full_name"] ?? "");
$email    = trim($_POST["email"] ?? "");
$company  = trim($_POST["company"] ?? "");
$message  = trim($_POST["message"] ?? "");

if ($fullName === "" || $email === "" || $message === "") {
    echo json_encode([
        "status" => "error",
        "message" => "Please fill in all required fields."
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "message" => "Please enter a valid email address."
    ]);
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'itdepartment080@gmail.com';
    $mail->Password   = 'PALITAN_MO_ITO_NG_BAGONG_APP_PASSWORD';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom('itdepartment080@gmail.com', 'Fastock Warehousing INC.');
    $mail->addAddress('outbound.fst@gmail.com', 'Fastock Admin');
    $mail->addReplyTo($email, $fullName);

    $safeFullName = htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8');
    $safeEmail    = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safeCompany  = htmlspecialchars($company, ENT_QUOTES, 'UTF-8');
    $safeMessage  = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

    $mail->isHTML(true);
    $mail->Subject = 'New Website Inquiry - Fastock Warehousing INC.';
    $mail->Body = "
        <div style='font-family: Arial, sans-serif; line-height:1.6; color:#333;'>
            <h2 style='color:#f97316;'>New Inquiry Received</h2>
            <p><strong>Full Name:</strong> {$safeFullName}</p>
            <p><strong>Email:</strong> {$safeEmail}</p>
            <p><strong>Company:</strong> {$safeCompany}</p>
            <p><strong>Message:</strong><br>{$safeMessage}</p>
        </div>
    ";

    $mail->AltBody =
        "New Inquiry Received\n\n" .
        "Full Name: {$fullName}\n" .
        "Email: {$email}\n" .
        "Company: {$company}\n" .
        "Message:\n{$message}";

    $mail->send();

    echo json_encode([
        "status" => "success",
        "message" => "Your inquiry has been sent successfully."
    ]);
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Mailer Error: " . $mail->ErrorInfo
    ]);
}