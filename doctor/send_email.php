<?php
function send_email($to, $status) {
    $subject = "Appointment Status";
    $message = "Your appointment has been $status.";
    $headers = "From: no-reply@yourdomain.com";

    mail($to, $subject, $message, $headers);
}
?>
