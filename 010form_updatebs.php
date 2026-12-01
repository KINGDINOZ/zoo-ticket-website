<!DOCTYPE html> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Update Visitor</title>
<meta charset="utf-8">
  
  <meta Name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
<?PHP
include ('001link_db2.php'); 
$VisitorID=$_GET['VisitorID'];
$query="SELECT * FROM visitors WHERE VisitorID='$VisitorID'";
$result=mysqli_query($conn,$query);
$num= mysqli_num_rows($result);

$i=0;
while ($i < $num) {
$show=mysqli_fetch_assoc($result);
$VisitorID=$show['VisitorID'];
$FullName=$show['FullName'];
$Email=$show['Email'];
$Phone=$show['Phone'];

?>
<div class="container">
<form action="011pros_update.php" method="post">
  <div class="form-group">
    <label for="VisitorID">Visitor ID:</label>
    <input type="text" class="form-control" Name="VisitorID" id="VisitorID" readonly="readonly" value="<?php echo $VisitorID; ?>" />
  </div>
  <div class="form-group">
    <label for="FullName">FullName:</label>
    <input type="text" class="form-control" Name="FullName" id="FullName"  value="<?php echo $FullName; ?>" />
  </div>
  
  <div class="form-group">
    <label for="Email">Dob:</label>
    <input type="text" class="form-control" Name="Email" id="Email"  value="<?php echo $Email; ?>" />
  </div>
  
  <div class="form-group">
    <label for="Phone">Phone:</label>
    <input type="text" class="form-control" Name="Phone" id="Phone"  value="<?php echo $Phone; ?>" />
  </div>
  

  <button  Name="SUBMIT" type="SUBMIT" class="btn btn-default">SUBMIT</button>
</form>

<?PHP
++$i;
}
?>
</body>
</html>