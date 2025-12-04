<?php
// Include database connection and email sending function
include('db_connection.php');
include('send_email.php'); // Create a send_email function to send emails

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $appointment_id = $_POST['appointment_id'];
    $action = $_POST['action'];

    // Update appointment status in the database
    if ($action == 'accept') {
        $status = 'Accepted';
    } else {
        $status = 'Rejected';
    }

    $query = "UPDATE appointments SET status = '$status' WHERE id = '$appointment_id'";
    if (mysqli_query($conn, $query)) {
        // Fetch patient email from database
        $result = mysqli_query($conn, "SELECT email FROM appointments WHERE id = '$appointment_id'");
        $row = mysqli_fetch_assoc($result);
        $patient_email = $row['email'];

        // Send email to the patient
        send_email($patient_email, $status);
        echo "Appointment status updated and email sent.";
    } else {
        echo "Failed to update appointment status.";
    }
}
?>
