<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // COMMON FIELDS
    $name  = $_POST['name'] ?? $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    // CONTACT FORM ONLY FIELDS
    $subject      = $_POST['subject'] ?? '';
    $message_text = $_POST['message'] ?? '';

    // QUOTE FORM ONLY FIELDS
    $freight_type    = $_POST['freight_type'] ?? '';
    $departure       = $_POST['departure'] ?? '';
    $delivery        = $_POST['delivery'] ?? '';
    $incoterms       = $_POST['incoterms'] ?? '';
    $weight          = $_POST['weight'] ?? '';
    $height          = $_POST['height'] ?? '';
    $width           = $_POST['width'] ?? '';
    $length          = $_POST['length'] ?? '';
    $additional_info = $_POST['additional_info'] ?? '';

    $fragile    = isset($_POST['fragile']) ? "Yes" : "No";
    $express    = isset($_POST['express']) ? "Yes" : "No";
    $insurance  = isset($_POST['insurance']) ? "Yes" : "No";
    $packaging  = isset($_POST['packaging']) ? "Yes" : "No";

    // BUILD EMAIL BODY BASED ON FORM TYPE
    if(!empty($freight_type)) {
        // QUOTE / INDEX FORM
        $body = "
        <h2>New Quote Request</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Freight Type:</strong> $freight_type</p>
        <p><strong>City of Departure:</strong> $departure</p>
        <p><strong>Delivery City:</strong> $delivery</p>
        <p><strong>Incoterms:</strong> $incoterms</p>
        <h3>Cargo Dimensions</h3>
        <p><strong>Weight:</strong> $weight</p>
        <p><strong>Height:</strong> $height</p>
        <p><strong>Width:</strong> $width</p>
        <p><strong>Length:</strong> $length</p>
        <h3>Additional Options</h3>
        <p><strong>Fragile:</strong> $fragile</p>
        <p><strong>Express Delivery:</strong> $express</p>
        <p><strong>Insurance:</strong> $insurance</p>
        <p><strong>Packaging:</strong> $packaging</p>
        <h3>Additional Info</h3>
        <p>$additional_info</p>";
    } else {
        // CONTACT FORM
        $body = "
        <h2>New Contact Request</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Subject:</strong> $subject</p>
        <p><strong>Message:</strong> $message_text</p>";
    }

    // SMTP SETTINGS
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'solitswebmaster@gmail.com';
    $mail->Password   = 'mnjdutdinuvsghxb';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587; 

    // SENDER & RECIPIENT
    $mail->setFrom('solitswebmaster@gmail.com', 'Traniso Logistics');
    $mail->addAddress('saroj@solits.com', 'Saroj');
    $mail->addBCC('solitswebmaster@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = "New Form Submission - Traniso Logistics";
    $mail->Body    = $body;

    $mail->send();
    echo "Mail sent successfully";

} catch (Exception $e) {
    echo "Failed: {$mail->ErrorInfo}";
}
?>
