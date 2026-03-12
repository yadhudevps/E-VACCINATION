<?php include 'admin_header.php';


if (isset($_GET['deid'])) {
    $deid = $_GET['deid'];
    
    
    $q_check = "SELECT expire_date FROM vaccines WHERE vaccine_id='$deid'";
    $res_check = select($q_check);
    
    if (sizeof($res_check) > 0) {
        $expire_date_str = $res_check[0]['expire_date'];
        
        // Convert dates to DateTime objects for comparison
        $expire_date = new DateTime($expire_date_str);
        $today = new DateTime();
        
        if ($expire_date < $today) {
            // Delete the vaccine only if the date is in the past
            $qq = "DELETE FROM vaccines WHERE vaccine_id='$deid'";
            delete($qq);
            alert("Expired vaccine deleted successfully!");
        } else {
            alert("Error: Cannot delete. Vaccine has not yet expired.");
        }
    }
    return redirect("admin_view_vaccines.php");
}
?>

<div class="main-banner header-text" id="top">
    <div class="Modern-Slider">
      <div class="item">
        <div class="img-fill" style="max-height: 400px;min-height: 400px">
            <img src="images/img22.jpg" alt="" style="max-height: 400px;min-height: 400px">
            <div class="text-content">
              <h5>Vaccine Stock Management</h5>
            </div>
        </div>
      </div>
    </div>
</div>
<center>
    <h1>View All Vaccine Details</h1>
    <table class="table" style="width: 1400px">
        <tr>
            <th>Sl.no</th>
            <th>Hospital Name</th>
            <th>Vaccine Name</th>
            <th>Quantity</th>
            <th>Manufacturer</th>
            <th>Manuf. Date</th>
            <th>Expire Date</th>
            <th>Min. Age</th>
            <th>Cost</th>
            <th>Status / Action</th>
        </tr>
        <?php
        // Query to fetch all vaccines and join with hospital name
        $q = "
            SELECT 
                v.*, 
                h.name AS hospital_name 
            FROM 
                vaccines v 
            INNER JOIN 
                hospitals h ON v.hospital_id = h.hospital_id 
            ORDER BY 
                v.expire_date ASC";

        $r = select($q);
        $i = 1;
        $today = new DateTime();
        
        foreach ($r as $row) {
            $vaccine_id = $row['vaccine_id'];
            $expire_date_str = $row['expire_date'];
            
            // --- CRITICAL EXPIRATION CHECK ---
            $expire_date = new DateTime($expire_date_str);
            $is_expired = ($expire_date < $today);
            
            // Determine row styling for expired vaccines
            $row_class = $is_expired ? 'table-danger' : '';
            $status_text = $is_expired ? 'EXPIRED!' : 'Active';
            $status_color = $is_expired ? 'text-danger font-weight-bold' : 'text-success';
        ?>
            <tr class="<?php echo $row_class; ?>">
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['hospital_name']; ?></td>
                <td><?php echo $row['vaccine_name']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo $row['manufacturer']; ?></td>
                <td><?php echo $row['manufacturer_date']; ?></td>
                <td><?php echo $expire_date_str; ?></td>
                <td><?php echo $row['minimum_age']; ?></td>
                <td>₹<?php echo number_format($row['cost'], 2); ?></td>
                
                <td>
                    <span class="<?php echo $status_color; ?>"><?php echo $status_text; ?></span>
                    
                    <?php if ($is_expired) { ?>
                        <a class="btn btn-danger btn-sm ml-2" 
                           href="?deid=<?php echo $vaccine_id; ?>" 
                           onclick="return confirm('Are you sure you want to delete this expired vaccine?');">
                            Delete Expired
                        </a>
                    <?php } ?>
                </td>
            </tr>
        <?php
        }
        ?>
    </table> 
</center>

<?php include 'footer.php' ?>