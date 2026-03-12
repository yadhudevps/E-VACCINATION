<?php include 'user_header.php';

// **ASSUMPTION**: The logged-in user's ID is stored in the variable $u_id
if (!isset($u_id)) {
    // This is a necessary fallback check to ensure $u_id is defined
    // You should ensure $u_id is properly set in your user_header.php or session
    $u_id = $_SESSION['user_id'] ?? null; 
    if (!$u_id) {
        // Handle case where user is not logged in or $u_id is not set
        alert("User ID not found. Please log in.");
        // Consider redirecting to the login page here
    }
}

?>
<div class="main-banner header-text" id="top">
    <div class="Modern-Slider">
      <div class="item">
        <div class="img-fill" style="max-height: 400px;min-height: 400px">
            <img src="images/img22.jpg" alt="" style="max-height: 400px;min-height: 400px">
            <div class="text-content">
              
              <h5>Vaccination Management</h5>
             
            </div>
        </div>
      </div>
    </div>
</div>
<center>
    <h1>View Bookings</h1>
<table class="table" style="width: 1000px"> <tr>
        <th>Sl.no</th>
        <th>Hospital Name</th>
		<th>Vaccine Name</th>       
		<th>Appointment Date</th>
        <th>Appointment Time</th>
        <th>Status</th>
    </tr>
    <?php 
    
    // SQL Query with INNER JOINs to fetch data from all three tables
    $q="
        SELECT 
            b.*, h.name AS hospital_name, v.vaccine_name 
        FROM 
            booking b 
        INNER JOIN 
            vaccines v ON b.vaccine_id = v.vaccine_id 
        INNER JOIN 
            hospitals h ON v.hospital_id = h.hospital_id 
        WHERE 
            b.user_id = '$u_id' 
        ORDER BY 
            b.booking_date DESC, b.booking_time DESC
    ";
    
    $r=select($q);
    $i=1;
    foreach ($r as $row) 
    {
        ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row['hospital_name']; ?></td>  <td><?php echo $row['vaccine_name']; ?></td>   <td><?php echo $row['booking_date']; ?></td>
        <td><?php echo $row['booking_time']; ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>
        <?php
    }
    ?>
</table> 
</center>

<?php include 'footer.php' ?>