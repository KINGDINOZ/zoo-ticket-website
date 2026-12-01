<!DOCTYPE html>
<html>
<head>
<title>Booking Ticket Form</title>
</head>
<body>
<?php 
include ('001link_db2.php'); 

$FullName = $_POST['FullName'];
$Email = $_POST['Email'];
$Phone = $_POST['Phone'];
//$email = $_POST['email'];
$query ="insert into visitors (FullName, Email, Phone)  values ('$FullName','$Email','$Phone')";
if (mysqli_query($conn, $query)) {
	//echo "<center><p><img src=\"$target_file\" width=\"190\" height=\"200\"><p>";
 
  echo "FullName :".$FullName."<br>";
  echo "Email :".$Email."<br>";
  echo "Phone :".$Phone."<br>";
  
  
    echo "New record created successfully";
	//echo "<a href=\"003data_tbl.php\">  list</a>"; 
	header("location: 003data_tbl.php");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}
mysqli_close($conn);
?> 
</body>
</html>
