<html>
<head>
 <title> Search Result </title>
 </head>
<body>

<center>
<h1> Search Result </h1>
</center>
<?php

$searchtype=$_POST['searchtype'];
$searchterm=$_POST['searchterm'];
$searchterm= trim($searchterm);

if (!$searchtype || !$searchterm)
{
	echo ' Please Enter your search. Please enter again.';
	exit;
}

include ('001link_db2.php');
$query = "select * from qry_search where ".$searchtype." like '%".$searchterm."%'";
$result = mysqli_query($conn,$query);
$num_results = mysqli_num_rows($result);
echo "<center>";
echo '<p>Bilangan yang dijumpai: '.$num_results.'</p>';

?>
<P><strong><center> Visitor List</strong></center>  
<table border="1" width="849" align="center" cellspacing="2" cellpadding="2">
<tr>
<td align="center" bgcolor="#FFCC00"><strong>FullName</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>Email</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>Phone</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>Ticket Type</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>Booking Date</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>Quantity</strong></td> 


</tr>
<?PHP

for ($i=0; $i <$num_results; $i++)
{
 $row = mysqli_fetch_array($result);
 echo "<tr>";
 echo "<td>" .$row["FullName"]. "</td>";
 echo "<td>" .$row["Email"].  "</td>";
 echo "<td>" .$row["Phone"]."</td>";
 echo "<td>" .$row["TicketType"]."</td>";
 echo "<td>" .$row["BookingDate"]."</td>";
 echo "<td>" .$row["Quantity"]."</td>";

}
echo "</table>";
echo "<center>";
echo "<br>";
 

 ?>
</body>
</html>
