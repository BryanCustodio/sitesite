<?php
header("Content-Type: application/json");

require './src/PHPMailer.php'; // if using composer
require './src/Exception.php'; // if using composer
require './src/SMTP.php'; // if using composer

$mail = new PHPMailer\PHPMailer\PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'itdepartment080@gmail.com'; 
    $mail->Password   = 'uklxnyuzxhbtipta'; // Gmail App Password
    $mail->SMTPSecure = 'ssl';
    $mail->Port       = 465;

    // Recipients
    $mail->setFrom('PHphillipines@gmail.com', 'PORNHUB PHILIPPINE');
    $mail->addAddress('outbound.fst@gmail.com');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'WE HAVE HIRING FOR MEN STEP SON VIDEOS';
    $mail->Body    = '<h3>Hello!</h3><p>This is a HR of PORNHUB PHILIPPINE.</p>';
    $mail->Body    = '<p>hello GOOD DAY APPLICANT!.</p>';
    $mail->Body    = '<p>Pwede kana mag start soon as posible dahil may mga project na tayo simula feb 30, 2026.</p>';
    $mail->AltBody = 'Hello GOOD DAY APPLICANT! CAN YOU SEND YOUR RESUME!.';
    $mail->send();

    echo json_encode([
        "status" => "success",
        "message" => "Email sent successfully"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $mail->ErrorInfo
    ]);
}
?>

<?php
// header("Content-Type: application/json");

// require './src/PHPMailer.php';
// require './src/Exception.php';
// require './src/SMTP.php';

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// $mail = new PHPMailer(true);

// try {
//     $mail->isSMTP();
//     $mail->Host       = 'smtp.gmail.com';
//     $mail->SMTPAuth   = true;
//     $mail->Username   = 'outbound.fst@gmail.com';
//     $mail->Password   = 'sbxkqgivvypjgrxj';
//     $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//     $mail->Port       = 587;

//     $mail->setFrom('outbound.fst@gmail.com', 'Outbound System');
//     $mail->addAddress('receiver@email.com');

//     $mail->isHTML(true);
//     $mail->Subject = 'Test Email';
//     $mail->Body    = '<h3>Hello!</h3><p>Test email working.</p>';
//     $mail->AltBody = 'Test email working.';

//     $mail->send();

//     echo json_encode([
//         "status" => "success",
//         "message" => "Email sent successfully"
//     ]);

// } catch (Exception $e) {
//     echo json_encode([
//         "status" => "error",
//         "message" => $mail->ErrorInfo
//     ]);
// }
?>

<?php
// require("src/PHPMailer.php");
// require("src/SMTP.php");
// require("src/Exception.php");

// $mail = new PHPMailer\PHPMailer\PHPMailer(true);

// try {
//     $mail->isSMTP();
//     $mail->Host       = 'smtp.gmail.com';
//     $mail->SMTPAuth   = true;
//     $mail->Username   = 'outbound.fst@gmail.com';
//     $mail->Password   = 'sbxkqgivvypjgrxj';
//     $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
//     $mail->Port       = 587;
//     // $mail->SMTPSecure = 'ssl';
//     // $mail->Port       = 465;

//     $mail->setFrom('outbound.fst@gmail.com', 'Outbound System');
//     // $mail->setFrom('isaiahnoelpsalazar@gmail.com', 'Mailer');
//     $mail->addAddress('isaiahnoelpsalazar@gmail.com', 'Joe User');     //Add a recipient
//     // $mail->addAddress('ellen@example.com');               //Name is optional
//     // $mail->addReplyTo('info@example.com', 'Information');
//     // $mail->addCC('cc@example.com');
//     // $mail->addBCC('bcc@example.com');

//     // $mail->addAttachment('/var/tmp/file.tar.gz');
//     // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');

//     $mail->isHTML(true);
//     $mail->Subject = 'Here is the subject testtestsetsetes';
//     $mail->Body    = 'This isasdasdadasdasdge body <b>in bold!</b>';
//     $mail->AltBody = 'This is the boasdfasfsadfasfasdfasfas text for non-HTML mail clients';

//     $mail->send();
//     echo 'Message has been sent';
// } catch (Exception $e) {
//     echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
// }
// require("./src/PHPMailer.php");
// require("./src/SMTP.php");
// require("./src/Exception.php");

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// $mail = new PHPMailer(true);

// try {
//     $mail->isSMTP();
//     $mail->Host       = 'smtp.gmail.com';
//     $mail->SMTPAuth   = true;
//     $mail->Username   = 'outbound.fst@gmail.com';
//     $mail->Password   = 'ikfkqdlxldqqqcwn'; 
//     $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//     $mail->Port       = 587;

//     $mail->setFrom('outbound.fst@gmail.com', 'Outbound System');
//     $mail->addAddress('isaiahnoelpsalazar@gmail.com');

//     $mail->isHTML(true);
//     $mail->Subject = 'Test Email';
//     $mail->Body    = 'Test email working <b>OK</b>';
//     $mail->AltBody = 'Test email working OK';

//     $mail->send();
//     echo 'Message has been sent';

// } catch (Exception $e) {
//     echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
// }
?>