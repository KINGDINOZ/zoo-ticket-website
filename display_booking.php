<!DOCTYPE html>
<html>
<head>
<title>Booking List</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h2>Booking List</h2>
        </div>
        <div class="card-body">
            
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Booking ID</th>
                        <th>Visitor Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Ticket Type</th>
                        <th>Booking Date</th>
                        <th>Quantity</th>
                        <th>Total Amount (RM)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include('001link_db2.php');
                    
                    $query = "SELECT b.BookingID, v.FullName, v.Phone, v.Email, 
                                     t.TicketType, b.BookingDate, b.Quantity, b.TotalAmount
                              FROM booking b
                              INNER JOIN visitors v ON b.VisitorID = v.VisitorID
                              INNER JOIN tickets t ON b.TicketID = t.TicketID
                              ORDER BY b.BookingID DESC";
                    
                    $result = mysqli_query($conn, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['BookingID'] . "</td>";
                            echo "<td>" . $row['FullName'] . "</td>";
                            echo "<td>" . $row['Phone'] . "</td>";
                            echo "<td>" . $row['Email'] . "</td>";
                            echo "<td>" . $row['TicketType'] . "</td>";
                            echo "<td>" . $row['BookingDate'] . "</td>";
                            echo "<td>" . $row['Quantity'] . "</td>";
                            echo "<td>" . number_format($row['TotalAmount'], 2) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center'>No bookings found</td></tr>";
                    }
                    
                    mysqli_close($conn);
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>