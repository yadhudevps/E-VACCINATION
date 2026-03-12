<?php include 'admin_header.php'; 
?>

<div class="main-banner header-text" id="top">
    <div class="Modern-Slider">
      <div class="item">
        <div class="img-fill" style="max-height: 400px;min-height: 400px">
            <img src="images/img22.jpg" alt="" style="max-height: 400px;min-height: 400px">
            <div class="text-content">
              
              <h5>Admin Payment Overview</h5>
             
            </div>
        </div>
      </div>
    </div>
</div>
<center>
    <h1>View All Payment Transactions</h1>
<table class="table" style="width: 1300px"> 
    <tr>
        <th>Sl.no</th>
        <th>Transaction Date</th>
        <th>User Name</th>
        <th>Hospital Name</th>
        <th>Vaccine Name</th>
        <th>Amount</th>
        <th>Method</th>
        <th>Ref No.</th>
        <th>Status</th>
    </tr>
    <?php 
    
    // SQL Query to join payments, bookings, vaccines, users, and hospitals
    $q="
        SELECT 
            p.*, 
            u.first_name, u.last_name, 
            h.name AS hospital_name,
            v.vaccine_name
        FROM 
            payments p 
        INNER JOIN 
            users u ON p.user_id = u.user_id 
        INNER JOIN 
            booking b ON p.booking_id = b.booking_id
        INNER JOIN 
            vaccines v ON b.vaccine_id = v.vaccine_id 
        INNER JOIN 
            hospitals h ON v.hospital_id = h.hospital_id 
        ORDER BY 
            p.transaction_date DESC
    ";
    
    $r=select($q);
    $i=1;
    foreach ($r as $row) 
    {
        // Format the amount for display
        $amount_formatted = number_format($row['amount'], 2);
        
        // Determine text color for status
        $status_color = ($row['status'] == 'Completed') ? 'text-success' : 'text-danger';
        
        ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row['transaction_date']; ?></td>
        <td><?php echo $row['first_name']; ?>&nbsp;<?php echo $row['last_name']; ?></td>
        <td><?php echo $row['hospital_name']; ?></td>
        <td><?php echo $row['vaccine_name']; ?></td>
        <td>₹<?php echo $amount_formatted; ?></td>
        <td><?php echo $row['payment_method']; ?></td>
        <td><?php echo $row['transaction_ref']; ?></td>
        <td><span class="<?php echo $status_color; ?>"><?php echo $row['status']; ?></span></td>
    </tr>
        <?php
    }
    ?>
</table> 
</center>

<?php include 'footer.php' ?>