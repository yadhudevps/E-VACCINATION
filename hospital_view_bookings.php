<?php include 'hospital_header.php';


if (!isset($hid)) {
    // Basic safety check/fallback
    $hid = $_SESSION['hospital_id'] ?? null;
}


if (isset($_GET['aid'])) {
    extract($_GET);

    // CRITICAL: We need to ensure we only approve if the status is NOT 'Pending Payment'.
    // We update the status to 'Accept' only if it was 'Pending Acceptance' (free) or 'Paid'.
    $q_check_status = "SELECT status FROM booking WHERE booking_id='$aid'";
    $res_status = select($q_check_status);
    
    // Assume acceptance is only for "Pending Acceptance" or "Paid"
    if (sizeof($res_status) > 0 && ($res_status[0]['status'] == 'Pending Acceptance' || $res_status[0]['status'] == 'Paid')) {
        $q = "UPDATE booking SET status='Accept' WHERE booking_id='$aid'";
        update($q);
        alert("Approved!");
    } else {
        alert("Cannot approve. Status is " . $res_status[0]['status'] . " or Invalid ID.");
    }
    return redirect("hospital_view_bookings.php");
}

if (isset($_GET['rid'])) {
    extract($_GET);
    $q = "UPDATE booking SET status='Reject' WHERE booking_id='$rid'";
    update($q);
    alert("Rejected!");
    return redirect("hospital_view_bookings.php");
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
    <table class="table" style="width: 1200px">
        <tr>
            <th>Sl.no</th>
            <th>User Name</th>
            <th>Gender</th>
            <th>Age</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Vaccine</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status / Action</th>
        </tr>
        <?php
        // --- CORRECTED SQL QUERY: Filtered by hospital and joined all tables ---
        $q = "
        SELECT 
            b.*, u.*, v.vaccine_name, h.hospital_id
        FROM 
            `booking` b
        INNER JOIN 
            `vaccines` v ON b.vaccine_id = v.vaccine_id
        INNER JOIN 
            `users` u ON b.user_id = u.user_id
        INNER JOIN 
            `hospitals` h ON v.hospital_id = h.hospital_id
        WHERE 
            h.hospital_id = '$hid'
        ORDER BY 
            b.booking_date DESC, b.booking_time DESC";

        $r = select($q);
        $i = 1;
        foreach ($r as $row) {
            // --- AGE CALCULATION LOGIC ---
            
            $dob_string = $row['dob'] ?? null;
            $age = 'N/A';

            if ($dob_string) {
                $dob = new DateTime($dob_string);
                $now = new DateTime();
                $interval = $now->diff($dob);
                $age = $interval->y;
            }

        ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['first_name']; ?>&nbsp;<?php echo $row['last_name']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $age; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['vaccine_name']; ?></td>
                <td><?php echo $row['booking_date']; ?></td>
                <td><?php echo $row['booking_time']; ?></td>

                <td>
                    <?php 
                        $status = $row['status'];
                        $booking_id = $row['booking_id'];
                        
                        // Case 1: Booking is pending payment (Hospital must wait)
                        if ($status == "Pending Payment") {
                    ?>
                        <p class="text-secondary mb-0">Awaiting User Payment</p>
                    <?php 
                        // Case 2: Booking is pending hospital approval (Free or Paid/Pending Acceptance)
                        } elseif ($status == "Pending Acceptance" || $status == "Paid") {
                    ?>
                        <a class="btn btn-info" href="?aid=<?php echo $booking_id ?>">Accept</a>
                        <a class="btn btn-danger" href="?rid=<?php echo $booking_id ?>">Reject</a>
                    <?php 
                        // Case 3: Booking is accepted (Ready for vaccination/certificate upload)
                        } elseif ($status == "Accept") {
                    ?>
                        <p class="text-success mb-2">Confirmed</p>
                        <a class="btn btn-primary" 
                          href="hospital_upload_certificate.php?booking_id=<?php echo $booking_id; ?>">
                           Upload Certificate
                        </a>
                    <?php 
                        // Case 4: Final status is Vaccinated (Display Link)
                        } elseif ($status == "Vaccinated") {
                    ?>
                        <span class="text-info">Vaccinated (Complete)</span>
                    <?php
                        // Case 5: Rejected or any other final status
                        } else {
                    ?>
                        <?php echo $status; ?>
                    <?php
                        }
                    ?>
                </td>
            </tr>
        <?php
        }
        ?>
    </table> 
    </form>
</center>


<?php include 'footer.php' ?>