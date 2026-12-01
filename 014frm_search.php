<html>
<head>
	<title>  Search </title>
 
</head>
<link rel="stylesheet" media="screen" href = "/static/css/bootstrap.min.css">
<body>

<h1 align="center"> Searching </h1>

<form  action="015proc_search2.php" method="post" >
  <div align="center"><span class="style1">Search for</span>:<br/>
    <Select NAME="searchtype">
         <Option VALUE="FullName">FullName</option>
         <Option VALUE="Email">Email</option>
         <Option VALUE="Phone">Phone</option>
		 <Option VALUE="TicketType">Ticket Type</option>
         <Option VALUE="BookingDate">Booking Date</option>
   
     
        
    </Select>
    <br />
Enter Search Term:<br />
<input name="searchterm" type="text" >
<br />

<input type="submit" name="search" value="Search" >
  </div>
</form>
</body>
</html>
