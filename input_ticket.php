<!DOCTYPE html>
<html>
<head>
<title>Booking Ticket Form</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php 
include ('001link_db2.php'); 

$FullName = mysqli_real_escape_string($conn, $_POST['FullName']);
$Phone = mysqli_real_escape_string($conn, $_POST['Phone']);
$Email = mysqli_real_escape_string($conn, $_POST['Email']);
$TicketID = intval($_POST['TicketID']);  // Changed from TicketType
$BookingDate = mysqli_real_escape_string($conn, $_POST['BookingDate']);
$Quantity = intval($_POST['Quantity']);
$TotalAmount = floatval($_POST['TotalAmount']);

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Insert into visitors table
    $query1 = "INSERT INTO visitors (FullName, Phone, Email)
              VALUES ('$FullName', '$Phone', '$Email')";
    
    if (!mysqli_query($conn, $query1)) {
        throw new Exception("Error inserting into visitors: " . mysqli_error($conn));
    }
    
    // Get the last inserted VisitorID
    $VisitorID = mysqli_insert_id($conn);
    
    // Insert into booking table (no need to insert into tickets - they already exist!)
    $query2 = "INSERT INTO booking (BookingDate, Quantity, TotalAmount, VisitorID, TicketID)
              VALUES ('$BookingDate', $Quantity, $TotalAmount, $VisitorID, $TicketID)";
    
    if (!mysqli_query($conn, $query2)) {
        throw new Exception("Error inserting into booking: " . mysqli_error($conn));
    }
    
    // Commit transaction
    mysqli_commit($conn);
    
    // Success - redirect to display page
    header("location: display_booking.php");
    exit();
    
} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    
    echo "<div class='container mt-5'>";
    echo "<div class='alert alert-danger'>";
    echo "<h4>Error occurred!</h4>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<a href='new_form_ticket.html' class='btn btn-primary'>Go Back</a>";
    echo "</div>";
    echo "</div>";
}

mysqli_close($conn);
?> 
</body>
</html>