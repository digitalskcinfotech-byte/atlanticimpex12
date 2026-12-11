<?php
$errorLogFile = __DIR__ . '/errors.txt';
if (file_exists($errorLogFile)) {
    file_put_contents($errorLogFile, '');
} else {
    touch($errorLogFile);
}
ini_set('log_errors', 1);
ini_set('error_log', $errorLogFile);
error_reporting(E_ALL);
ini_set('display_errors', 0);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /////////////////////////////////////////////////////////////
    // 1️⃣ GET DOMAIN NAME SAFELY
    $domainName = $_SERVER['HTTP_HOST'] ?? '';
    if (empty($domainName) && isset($_SERVER['HTTP_REFERER'])) {
        $domainName = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
    }
    if (empty($domainName)) {
        $domainName = "Unknown Domain"; // Fallback
    }
    $googleScriptURL = "https://script.google.com/macros/s/AKfycbx741MnVxRiGiyKzLSJouAojU2-VcmMlEMtVhQayV9NdUy63VM3PIn8ln1yHGYSnxgy/exec";

    $data = [
        "domain"    => $domainName,
        "name"      => $_POST["name"] ?? '',
        "email"     => $_POST["email"] ?? '',
        "mobile_no" => $_POST["mobile_no"] ?? '',
        "subject"   => $_POST["subject"] ?? '',
        "message"   => $_POST["message"] ?? ''
    ];

    $ch = curl_init($googleScriptURL);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $gs_response = curl_exec($ch);
    curl_close($ch);

    /////////////////////////////////////////////////////////////



    
    // 3️⃣ SEND EMAIL VIA PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sleekind2006@gmail.com'; 
        $mail->Password = 'hsbpvbjlozkegpnd'; // Gmail App Password
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('atlanticimpex2006@gmail.com', 'Website Enquiry Form');
        $mail->addAddress('atlanticimpex2006@gmail.com');
        $mail->isHTML(true);
        $mail->Subject = "Website Enquiry Form";

        $companyName = "Atlantic Impex";
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $websiteUrl = $protocol . '://' . $_SERVER['HTTP_HOST'];

        $mail->Body = "
            <b>Domain:</b> " . htmlspecialchars($domainName) . "<br>
            <b>Name:</b> " . htmlspecialchars($_POST["name"]) . "<br>
            <b>Mobile:</b> " . htmlspecialchars($_POST["mobile_no"]) . "<br>
            <b>Email:</b> " . htmlspecialchars($_POST["email"]) . "<br>
            <b>Subject:</b> " . htmlspecialchars($_POST["subject"]) . "<br>
            <b>Message:</b> " . nl2br(htmlspecialchars($_POST["message"])) . "<br><br>
            <hr>
            <p style='font-size: 14px; color: #555;'>Best Regards,<br>
            $companyName<br>
            <a href='$websiteUrl'>$websiteUrl</a></p>
        ";

        $mail->send();

        echo "<script>
            alert('Form submitted successfully! Data sent to Email.');
            window.location.href = document.referrer || '/';
        </script>";

    }catch (Exception $e) {
        $errorMessage = "Email failed: " . $mail->ErrorInfo;
        error_log($errorMessage . PHP_EOL, 3, $errorLogFile);  // Logs exact error to errors.txt

        echo json_encode([
            "status"  => "error",
            "message" => $errorMessage
        ]);
    }
}
?>
