<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>New Data</title>
<style type="text/css">
<!--
.style1 {font-size: 18px}
-->
</style>

<link rel="stylesheet" type="text/css" href="../menu/pro_dropdown_3/pro_dropdown_3.css" />

<script src="../menu/pro_dropdown_3/stuHover.js" type="text/javascript"></script>
<meta charset="utf-8">
 
  <meta Name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<?PHP
 //include('../menu/main_menu.php'); 
include ('001link_db2.php');
$sql="SELECT * from visitors ORDER BY FullName ASC";
$result = mysqli_query($conn,$sql) or die(mysql_error());
?>
<div class="container">
<P><strong><center> List name of visitor</strong></center>
<table class="table table-hover" border="1" width="849" align="center" cellspacing="2" cellpadding="2">
  <thead>
<tr>
<td align="center" bgcolor="#FFCC00"><strong>VisitorID</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>FullName</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>Email</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>Phone</strong></td>

<td align="center" bgcolor="#FFCC00"><strong>Edit</strong></td>
<td align="center" bgcolor="#FFCC00"><strong>Delete</strong></td>
</tr>
  </thead>
<?PHP
while ($row=mysqli_fetch_array($result))
{
echo "<tr>";
$VisitorID=$row["VisitorID"];
echo "<td>" .$row["VisitorID"]. "</td>";
echo "<td>" .$row["FullName"]. "</td>";
echo "<td>" .$row["Email"]. "</td>";
echo "<td>" .$row["Phone"]."</td>";

echo "<td>","<a href=\"010form_updatebs.php?VisitorID=$VisitorID\">Edit</a>";

echo "<td>","<a  href=\"012pros_delete.php?VisitorID=$VisitorID\">Delete</a>";


}
echo "</table>";
echo "<center>";
echo "<br>";
echo "</div>";
?>
</body>
</html>