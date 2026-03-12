<?php include 'hospital_header.php';

// Assuming $hid is set

// --- File Upload and Database Update Logic ---
if (isset($_POST['upload_certificate'])) {
    // 1. Get booking_id from hidden field
    extract($_POST); 

    // Check if a file was uploaded and check for common errors
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {
        
        // **CRITICAL FILE TYPE CHECK**
        // Note: mime_content_type() requires the 'fileinfo' extension to be enabled in php.ini
        $file_type = mime_content_type($_FILES['certificate']['tmp_name']);
        
        if ($file_type != 'application/pdf') {
            alert("Error: Only PDF files are allowed for certificate upload.");
            return redirect("hospital_upload_certificate.php?booking_id=$booking_id");
        }

        $target_dir = "certificates/"; // Directory where files will be stored
        $file_name = basename($_FILES["certificate"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name; 

        // Ensure the 'certificates' directory exists and is writable
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Attempt to set permissions again (WAMP fix)
        chmod($target_dir, 0777);


        if (move_uploaded_file($_FILES["certificate"]["tmp_name"], $target_file)) {
            
            // 2. Update booking status to 'Vaccinated' and save the file path
            $q1 = "UPDATE booking SET status='Vaccinated', certificate_path='$target_file' WHERE booking_id='$booking_id'";
            
            // --- CRITICAL DEBUGGING STEP: USE RAW MYSQLI QUERY TO GET ERROR ---
            global $con; // Ensure your database connection variable is accessible
            $result = mysqli_query($con, $q1); // Execute the query
            
            if ($result) {
                // SUCCESS: Database operation worked
                alert("Certificate uploaded and booking marked as Vaccinated!");
                return redirect("hospital_view_bookings.php");
            } else {
                // FAILURE: Capture and display the exact MySQL error
                $error_message = mysqli_error($con);
                
                // If DB fails, delete the uploaded file to clean up
                unlink($target_file);
                
                // This alert will show the specific cause (e.g., Data too long)
                alert("DATABASE UPDATE FAILED! MySQL Error: " . $error_message); 
                
                // You can also stop the page to view the error:
                // die("MySQL Error: " . $error_message . "<br>Query: " . $q1); 
            }
        } else {
            alert("Sorry, there was an error moving the uploaded file. Check folder permissions.");
        }
    } else {
        alert("Please select a PDF file to upload.");
    }
}

// Check if booking ID is passed (for initial load)
if (isset($_GET['booking_id'])) {
    $booking_id_to_upload = $_GET['booking_id'];
} else {
    alert("Invalid booking ID.");
    return redirect("hospital_view_bookings.php");
}
?>

<div class="main-banner header-text" id="top">
    <div class="Modern-Slider">
      <div class="item">
        <div class="img-fill" style="max-height: 400px;min-height: 400px">
            <img src="images/img22.jpg" alt="" style="max-height: 400px;min-height: 400px">
            <div class="text-content">
                <h5>Certificate Upload</h5>
            </div>
        </div>
      </div>
    </div>
</div>
<center>
    <h1>Upload Certificate for Booking #<?php echo $booking_id_to_upload; ?></h1>
    
    <form method="post" enctype="multipart/form-data" style="width: 500px" class="form">
        <input type="hidden" name="booking_id" value="<?php echo $booking_id_to_upload; ?>">

        <div class="form-group">
            <label style="color: black;">Select PDF Certificate:</label>
            <input type="file" name="certificate" accept=".pdf" class="form-control" required>
            <small class="form-text text-muted">Upload file must be in PDF format.</small>
        </div>

        <div class="form-group mt-4">
            <button type="submit" name="upload_certificate" class="btn btn-primary">
                Upload & Mark Vaccinated
            </button>
        </div>
    </form>
</center>

<?php include 'footer.php' ?>