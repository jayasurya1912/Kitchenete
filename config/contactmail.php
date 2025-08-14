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

if (isset($_POST['contactsubmit'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email   = $_POST['email'];
    $address  = $_POST['address'];
    $mobile   = $_POST['mobile'];
    $date   = $_POST['date'];
    $ongoing   = $_POST['ongoing'];
    $visit   = $_POST['visit'];
   
   

    $query = "INSERT INTO contact (firstname, lastname, email, address,mobile, date,ongoing,visit) 
              VALUES ('$fname','$lname', '$email', '$address', '$mobile','$date','$ongoing','$visit')";
    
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
                <p><strong>First Name:</strong> $fname</p>
                <p><strong>last Name:</strong> $lname</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Address:</strong> $address</p>
                   <p><strong>Mobile:</strong> $mobile</p>
                <p><strong>Date:</strong> $date</p>
                  <p><strong>Ongoiong:</strong> $ongoing</p>
                <p><strong>Visit:</strong> $visit</p>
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