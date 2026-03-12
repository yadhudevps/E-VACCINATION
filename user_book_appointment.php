<?php include 'user_header.php';


if (!isset($u_id)) {
    $u_id = $_SESSION['u_id'] ?? null;
}

if (isset($_GET['vaccine_id'])) {
    extract($_GET);
    $vaccine_id_from_url = $_GET['vaccine_id'];

    // Fetch vaccine details including cost for display
    $q1 = "SELECT * FROM vaccines INNER JOIN hospitals USING(hospital_id) WHERE vaccine_id='$vaccine_id_from_url'";
    $res = select($q1);
    if (sizeof($res) > 0) {
        $vaccine_name = $res[0]['vaccine_name'];
        $hospital_name = $res[0]['name'];
        $vaccine_cost = $res[0]['cost'];
    } else {
        alert("Vaccine not found!");
        return redirect("user_view_vaccine_available_hospitals.php");
    }
}

if (isset($_POST['book_vaccine'])) {
    extract($_POST);

    $q_check = "SELECT cost, quantity FROM vaccines WHERE vaccine_id='$vaccine_id'";
    $res_check = select($q_check);
    
    if (sizeof($res_check) > 0) {
        $quantity = $res_check[0]['quantity'];
        $cost = floatval($res_check[0]['cost']); // Ensure cost is a number
        
        if ($quantity >= "1") {
            $booking_date = $_POST['booking_date'];
            $booking_time = $_POST['booking_time'];
            
            // Basic validation to prevent past dates
            $current_date = date('Y-m-d');
            if ($booking_date < $current_date) {
                alert("Please select a valid future date.");
                return redirect("user_book_appointment.php?vaccine_id=" . $vaccine_id);
            }
            
            // 1. DETERMINE STATUS AND INSERT BOOKING
            $status = ($cost > 0) ? 'Pending Payment' : 'Pending Acceptance'; 
            
            // --- CRITICAL FIX: Added NULL for the 'certificate_path' column (7th value) ---
            $q = "INSERT INTO booking VALUES(null, '$vaccine_id', '$u_id', '$booking_date','$booking_time', '$status', NULL)";
            
            $new_booking_id = insert($q);
            
            // Check if insertion failed
            if (!$new_booking_id) {
                 alert("Booking failed due to a database error. Please try again.");
                 return redirect("user_view_vaccine_available_hospitals.php");
            }
            
            // 2. UPDATE INVENTORY: Decrease quantity
            $q2 = "UPDATE vaccines SET quantity=quantity-1 WHERE vaccine_id='$vaccine_id'";
            update($q2);
            
            // 3. REDIRECT BASED ON COST
            if ($cost > 0) {
                // Redirect to the payment page
                alert("Appointment scheduled. Proceeding to payment.");
                return redirect("user_make_payment.php?booking_id=$new_booking_id&amount=$cost");
            } else {
                // Free vaccine: confirm and await hospital acceptance
                alert("Appointment booked! Waiting for hospital acceptance.");
                return redirect("user_view_my_bookings.php");
            }
            
        } else {
            alert("Vaccine not available");
            return redirect("user_view_vaccine_available_hospitals.php");
        }    
    } else {
        alert("Vaccine not found!");
        return redirect("user_view_vaccine_available_hospitals.php");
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
    <h1>Book Your Vaccine Appointment</h1>
    <form method="post" class="form" style="width: 500px">
        <input type="hidden" name="vaccine_id" value="<?php echo $vaccine_id_from_url; ?>">

        <div class="form-group">
            <label>Vaccine Name:</label>
            <input type="text" class="form-control" value="<?php echo isset($vaccine_name) ? $vaccine_name : ''; ?>" readonly>
        </div>
        
        <div class="form-group">
            <label>Hospital Name:</label>
            <input type="text" class="form-control" value="<?php echo isset($hospital_name) ? $hospital_name : ''; ?>" readonly>
        </div>
        
        <div class="form-group">
            <label>Cost:</label>
            <input type="text" class="form-control" value="₹<?php echo isset($vaccine_cost) ? number_format($vaccine_cost, 2) : 'N/A'; ?>" readonly>
        </div>


        <div class="form-group">
            <label>Select Date:</label>
            <input type="date" name="booking_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
        </div>

        <div class="form-group">
            <label>Select Time:</label>
            <input type="time" name="booking_time" class="form-control" required>
        </div>

        <div class="form-group">
            <button type="submit" name="book_vaccine" class="btn btn-primary">Confirm Booking</button>
        </div>
    </form>
</center>

<?php include 'footer.php' ?>