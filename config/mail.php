<?php 
session_start();
include('connect.php');

// Import PHPMailer classes
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if (isset($_POST['franshis-submit'])) {
    $fullname = $_POST['fullname'];
    $email   = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $address  = $_POST['address'];
    $investment = $_POST['investmentrange'];
   

    $query = "INSERT INTO franshis (fullname, email,mobile, address, investment) 
              VALUES ('$fullname', '$email', '$mobile', '$address','$investment')";
    
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $mail = new PHPMailer(true);

        try {
            // Mail server settings
            $mail->SMTPDebug  = 0;
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'webkitchenete@gmail.com';
            $mail->Password   = 'mclscnccfdaifxyh';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Mail content
            $mail->setFrom('webkitchenete@gmail.com', 'Kitchenete');
            $mail->addAddress('webkitchenete@gmail.com', 'Kitchenete');
            $mail->isHTML(true);
            $mail->Subject = 'New Service Enquiry';
            $mail->Body    = "
                <h3>New Service Enquiry</h3>
                <p><strong>Full Name:</strong> $fullname</p>
                <p><strong>Mobile:</strong> $mobile</p>
                <p><strong>Address:</strong> $address</p>
                <p><strong>Service:</strong> $investment</p>
            ";

            $mail->send();
            $_SESSION['status'] = "Thank you for contact us - kitchenete!";
        } catch (Exception $e) {
            $_SESSION['status'] = "Saved, but email failed: {$mail->ErrorInfo}";
        }
    } else {
        $_SESSION['status'] = "Failed to save your data!";
    }

    header("Location:../index.php");
    exit();
} else {
    header('Location:index.php');
    exit();
}

?>