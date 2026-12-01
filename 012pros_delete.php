<?PHP
$VisitorID = $_GET['VisitorID'];
include ('001link_db2.php'); 
// padam child table dulu (child - table yang ada foreign key)
mysqli_query($conn,
  "DELETE FROM Booking WHERE VisitorID='$VisitorID'"
);

// kemudian padam visitors (parent)
$result = mysqli_query($conn,
  "DELETE FROM visitors WHERE VisitorID='$VisitorID'"
);

if ($result==TRUE)
{	echo "record successfully Deleted";
    header("location:009editanddelete.php");
 }
if ($result==FALSE) 
{echo "record unsuccessfully Deleted";
  header("location:009editanddelete.php");}
mysqli_close($conn);
?>