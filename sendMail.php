<!-- jQuery library -->
<script src="js/jquery.min.js"></script>

<!-- jsPDF library -->
<script src="js/jsPDF/dist/jspdf.min.js"></script>

<?php
use \PHPMailer\PHPMailer\PHPMailer;
use \PHPMailer\PHPMailer\Exception;

    if(isset($_POST['submit'])){
        sendMail();
    }
function sendMail(){
    require_once('SMTP.php');
require_once('PHPMailer.php');
require_once('Exception.php');




$mail=new PHPMailer(true); // Passing `true` enables exceptions

try {
    //settings
    $mail->SMTPDebug=0; // Enable verbose debug output
    $mail->isSMTP(); // Set mailer to use SMTP
    $mail->Host='smtp.gmail.com';
    $mail->SMTPAuth=true; // Enable SMTP authentication
    $mail->Username='bezay.aacharay@gmail.com'; // SMTP username
    $mail->Password='Gho$trider1'; // SMTP password
    $mail->SMTPSecure='ssl';
    $mail->Port=465;

    $mail->setFrom('bezay.aacharay@gmail.com', 'Payroll Management System');

    //recipient
    $mail->addAddress('bijayacharay@gmail.com', 'Your Payroll');     // Add a recipient

    //content
    $mail->isHTML(true); // Set email format to HTML
    $mail->Subject='Your Payroll for shift.';
    $mail->Body='You can find your attachment below.';
    //$mail->AltBody='This is the body in plain text for non-HTML mail clients';


    $mail->send();

    echo 'Message has been sent';
} 
catch(Exception $e) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: '.$mail->ErrorInfo;
}
}

//header('Location:success.php')
?>