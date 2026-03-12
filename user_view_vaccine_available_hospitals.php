<?php include 'user_header.php';

// --- REMOVED DIRECT BOOKING LOGIC ---
// The old logic that handled booking via GET['book_id'] is removed,
// as booking is now handled by redirecting to user_book_appointment.php.

?>
<div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <div class="item">
            <div class="img-fill" style="max-height: 400px;min-height: 400px">
                <img src="images/img22.jpg" alt="" style="max-height: 400px;min-height: 400px">
                <div class="text-content">
                  
                  <h5>Covid Care With Vaccination</h5>
                 
                </div>
            </div>
          </div>
        </div>
    </div>
    <center>
      <h1>View Vaccine Availability</h1>
<table class="table" style="width: 1300px"> <tr>
        <th>Sl.no</th>
        <th>Hospital Name</th>
        <th>Place</th>
        <th>Phone</th>
        <th>Vaccine Name</th>
        <th>Cost</th>           <th>Min. Age</th>       <th>Quantity</th>
        <th>Expiry Date</th>    <th>Google Location</th>
        <th>Action</th>
    </tr>
    <?php 
    $q="SELECT * FROM vaccines INNER JOIN hospitals USING(hospital_id) ORDER BY hospitals.name, vaccines.vaccine_name";
    $r=select($q);
    $i=1;
    $today = new DateTime();
    
    foreach ($r as $row) 
    {
        $vaccine_id = $row['vaccine_id'];
        $quantity = $row['quantity'];
        $expire_date = new DateTime($row['expire_date']);
        $is_expired = ($expire_date < $today);
        
        $row_class = $is_expired ? 'table-warning' : '';
        $exp_class = $is_expired ? 'text-danger font-weight-bold' : '';
        
        // Show row only if quantity > 0 OR if expired (to allow admin to see expired inventory)
        // For a user view, we should generally only show available vaccines.
        if ($quantity <= 0 && !$is_expired) {
            // Optional: Skip completely if out of stock but not expired.
            // continue; 
        }

        ?>
    <tr class="<?php echo $row_class; ?>">
        <td><?php echo $i++; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['place']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['vaccine_name']; ?></td>
        <td>₹<?php echo number_format($row['cost'], 2); ?></td> <td><?php echo $row['minimum_age']; ?></td> <td><?php echo $quantity; ?></td>
        <td class="<?php echo $exp_class; ?>"><?php echo $row['expire_date']; ?></td> <td><a href="<?php echo $row['google_location']; ?>" target="_blank">View on Map</a></td>
        
        <td>
            <?php 
            if ($is_expired) {
                echo "<span class='text-danger'>EXPIRED</span>";
            } elseif ($quantity <= 0) {
                echo "<span class='text-secondary'>Out of Stock</span>";
            } else {
            ?>
                <a class="btn btn-info btn-sm" href="user_book_appointment.php?vaccine_id=<?php echo $vaccine_id; ?>">Book</a>
            <?php
            }
            ?>
        </td>

    </tr>
        <?php
    }
    ?>
</table>  
</center>


<?php include 'footer.php' ?>