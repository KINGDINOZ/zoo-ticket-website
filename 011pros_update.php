<?php 
include('001link_db2.php'); 

// Get POST data safely
$VisitorID = $_POST['VisitorID'] ?? ''; 
$FullName = $_POST['FullName'] ?? '';
$Email = $_POST['Email'] ?? '';
$Phone = $_POST['Phone'] ?? '';

// Check if VisitorID is provided
if($VisitorID != '') {
    // Update query
    $query = "UPDATE visitors SET FullName='$FullName', Email='$Email', Phone='$Phone' 
              WHERE VisitorID='$VisitorID'";

    mysqli_query($conn, $query) or die(mysqli_error($conn));

    // Redirect after update
    header("Location: 009editanddelete.php");
    exit();
} else {
    echo "VisitorID is missing!";
}

mysqli_close($conn);
?>
