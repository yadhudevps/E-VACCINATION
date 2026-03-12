<?php 
include 'user_header.php';

// --- INITIAL USER CHECK ---
// Ensure $u_id is available, assuming it's either from the session or set in user_header.php
if (!isset($u_id)) {
    // Basic safety fallback check
    $u_id = $_SESSION['u_id'] ?? null; 
    if (!$u_id) {
        // Display error and redirect if user session is missing
        alert("Error: User session expired. Please log in.");
        // Assuming a function like redirect() exists and handles the header redirect
        // return redirect("login.php"); 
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
    <h1>My Bookings & Status</h1>
    <table class="table" style="width: 1200px"> 
        <tr>
            <th>Sl.no</th>
            <th>Hospital Name</th>
            <th>Vaccine Name</th>
            <th>Appointment Date</th>
            <th>Appointment Time</th>
            <th>Status</th>
            <th>Action</th> 
        </tr>
        <?php 
        
        // --- SQL QUERY TO FETCH BOOKINGS ---
        $q="
            SELECT 
                b.*, 
                h.name AS hospital_name, 
                v.vaccine_name,
                v.cost AS vaccine_cost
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
        
        $r = select($q);
        $i = 1;

        if (is_array($r) && count($r) > 0) {
            foreach ($r as $row) {
                // Define variables for easier access
                $booking_status = $row['status'];
                $booking_id = $row['booking_id'];
                $vaccine_cost = $row['vaccine_cost'];
                // Assume 'certificate_path' is a column in the 'booking' table
                $certificate_path = $row['certificate_path'] ?? null;
                
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($row['hospital_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['booking_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['booking_time']); ?></td>
                    <td><?php echo htmlspecialchars($booking_status); ?></td>
                    
                    <td>
                        <?php 
                        
                        // --- INVOICE/PAYMENT/CERTIFICATE LOGIC ---

                        // Check if the invoice should be shown (after payment/acceptance)
                        $show_invoice = in_array($booking_status, ['Accept', 'Paid', 'Vaccinated']);

                        // 1. Pending Payment (Highest Priority Action)
                        if ($booking_status == 'Pending Payment' && $vaccine_cost > 0) {
                            ?>
                            <a href="user_make_payment.php?booking_id=<?php echo $booking_id; ?>&amount=<?php echo $vaccine_cost; ?>" 
                               class="btn btn-warning btn-sm">
                                Complete Payment (₹<?php echo number_format($vaccine_cost, 2); ?>)
                            </a>
                            <?php
                        } 
                        
                        // 2. View Invoice (For Accepted/Paid/Vaccinated)
                        if ($show_invoice) {
                            // Target="_blank" opens the invoice in a new tab for easier printing
                            ?>
                            <a href="user_view_invoice.php?booking_id=<?php echo $booking_id; ?>" 
                               class="btn btn-info btn-sm">
                                <i class="fa fa-file-text-o"></i> View Invoice
                            </a>
                            <?php
                        }

                        // 3. Download Certificate (Only for Vaccinated)
                        if ($booking_status == 'Vaccinated') {
                            if ($certificate_path) {
                                ?>
                                <a href="<?php echo htmlspecialchars($certificate_path); ?>" 
                                   class="btn btn-success btn-sm mt-1" download>
                                    <i class="fa fa-download"></i> Certificate
                                </a>
                                <?php
                            } else {
                                echo "<span class='text-secondary'>File Missing</span>";
                            }
                        } 

                        // 4. Fallback Display for statuses that need no action
                        if (!$show_invoice && $booking_status != 'Pending Payment') {
                            // If it's Pending Acceptance, Rejected, or a custom status that doesn't need a button
                            echo "<span class='text-secondary'>No Action</span>";
                        }
                        ?>
                    </td>
                </tr>
                <?php
            }
        } else {
            // Display a message if no bookings are found
            ?>
            <tr>
                <td colspan="7" class="text-center">No bookings found for your account.</td>
            </tr>
            <?php
        }
        ?>
    </table> 
</center>

<?php include 'footer.php' ?>