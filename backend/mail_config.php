<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* LOAD PHPMailer FILES */
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

/**
 * SEND EMAIL FUNCTION
 */
function sendMail($to, $subject, $body) {

    $mail = new PHPMailer(true);

    try {
        /* SMTP SETTINGS */
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        /* 🔴 PUT YOUR DETAILS HERE 🔴 */
        $mail->Username   = 'royalchallengers1811@gmail.com';     // YOUR GMAIL ID
        $mail->Password   = 'snsl uthq qexa nxhj';       // GMAIL APP PASSWORD
        /* 🔴 END 🔴 */

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        /* EMAIL HEADERS */
        $mail->setFrom('yourgmail@gmail.com', 'Chill Guyss');
        $mail->addAddress($to);

        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
