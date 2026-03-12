<?php include 'hospital_header.php';

// Assuming $hid is set globally by hospital_header.php
if (!isset($hid)) {
    $hid = $_SESSION['hospital_id'] ?? null;
}


// --- Logic for Adding a New Vaccine ---
if (isset($_POST['manage'])) {
    extract($_POST);
    
    // CRITICAL FIX: Ensure the correct number of values are inserted (9 values + NULL for certificate_path, if added)
    // Assuming 10 total columns: vaccine_id, hospital_id, vname, qun, manu, manu_date, use_date, m_age, prize, date_time
    $q2 = "INSERT INTO `vaccines` VALUES(NULL, '$hid', '$vname', '$qun', '$manu', '$manu_date', '$use_date', '$m_age', '$prize', NOW())";
    
    if (insert($q2)) {
        alert("add successfully.....!");
    } else {
        alert("Database insert failed. Check column names/types.");
    }
    return redirect("hospital_manage_vaccine_availability.php");
}

// --- Logic for Updating a Vaccine ---
if (isset($_POST['update'])) {
    extract($_POST);
    
    // CRITICAL FIX: Using correct column names
    $qr1 = "UPDATE vaccines SET 
                vaccine_name='$vname', 
                quantity='$qun', 
                manufacturer='$manu', 
                manufacturer_date='$manu_date', 
                expire_date='$use_date', 
                minimum_age='$m_age', 
                cost='$prize' 
            WHERE vaccine_id='$upid'";
            
    update($qr1);
    alert("Updated Successfull");
    return redirect("hospital_manage_vaccine_availability.php");
}

// --- NEW Deletion Logic for Expired Vaccine (Hospital) ---
if (isset($_GET['deid'])) {
    $deid = $_GET['deid'];
    
    // 1. Check if the vaccine is indeed expired and belongs to this hospital
    $q_check = "SELECT expire_date, hospital_id FROM vaccines WHERE vaccine_id='$deid'";
    $res_check = select($q_check);
    
    if (sizeof($res_check) > 0 && $res_check[0]['hospital_id'] == $hid) {
        $expire_date_str = $res_check[0]['expire_date'];
        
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
    } else {
        alert("Error: Vaccine not found or does not belong to your hospital.");
    }
    return redirect("hospital_manage_vaccine_availability.php");
}

?>
<style type="text/css">
    h1 { color: white; }
    th { color: white; }
    td { color: white; }
    /* Added a style to ensure text is visible against a light table background */
    .text-black { color: black !important; } 
    .text-red { color: red !important; font-weight: bold; }
</style>

<center>
    <form method="post">

        <?php
        // --- UPDATE FORM (Omitted for brevity, assumed correct) ---
        if (isset($_GET['upid'])) {
            $q = "select * from vaccines where vaccine_id='$upid' ";
            $res1 = select($q);
        ?>
            <div class="main-banner header-text" id="top">
                <div class="Modern-Slider">
                    <div class="item">
                        <div class="img-fill">
                            <img src="images/img22.jpg" alt="">
                            <div class="text-content">
                                <center>
                                    <h1>Update Vaccine Availability</h1>
                                    <table class="table" style="width: 600px">
                                        <tr><th>Vaccine</th><td><input type="text" class="form-control" name="vname" value="<?php echo $res1[0]['vaccine_name'] ?>" required></td></tr>
                                        <tr><th>Quantity</th><td><input type="text" class="form-control" name="qun" value="<?php echo $res1[0]['quantity'] ?>" required></td></tr>
                                        <tr><th>Manufacturer Name</th><td><input type="text" class="form-control" name="manu" value="<?php echo $res1[0]['manufacturer'] ?>" required></td></tr>
                                        <tr><th>Manufacturer Date</th><td><input type="date" class="form-control" name="manu_date" value="<?php echo $res1[0]['manufacturer_date'] ?>" required></td></tr>
                                        <tr><th>Use Before date</th><td><input type="date" class="form-control" name="use_date" value="<?php echo $res1[0]['expire_date'] ?>" required></td></tr>
                                        <tr><th>Minimum Age</th><td><input type="text" class="form-control" name="m_age" value="<?php echo $res1[0]['minimum_age'] ?>" required></td></tr>
                                        <tr><th>Prize</th><td><input type="text" class="form-control" name="prize" value="<?php echo $res1[0]['cost'] ?>" required></td></tr>
                                        <tr><td colspan="2" align="center"><input type="submit" class="btn btn-primary" name="update" value="Update"></td></tr>
                                    </table>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php
        // --- MANAGE FORM (Omitted for brevity, assumed correct) ---
        } else {
        ?>
            <div class="main-banner header-text" id="top">
                <div class="Modern-Slider">
                    <div class="item">
                        <div class="img-fill">
                            <img src="images/img22.jpg" alt="">
                            <div class="text-content">
                                <center>
                                    <h1>Manage Vaccine Availability</h1>
                                    <table class="table">
                                        <tr><th>Vaccine Name</th><td><input type="text" name="vname" required="" class="form-control"></td></tr>
                                        <tr><th>Quantity</th><td><input type="text" name="qun" required="" class="form-control"></td></tr>
                                        <tr><th>Manufacturer Name</th><td><input type="text" name="manu" required="" class="form-control"></td></tr>
                                        <tr><th>Manufacturer Date</th><td><input type="date" name="manu_date" required="" class="form-control"></td></tr>
                                        <tr><th>Use Before date</th><td><input type="date" name="use_date" required="" class="form-control"></td></tr>
                                        <tr><th>Minimum Age</th><td><input type="text" name="m_age" required="" class="form-control"></td></tr>
                                        <tr><th>Prize</th><td><input type="text" name="prize" required="" class="form-control"></td></tr>
                                        <tr><td colspan="2" align="center"><input type="submit" name="manage" value="Add" class="btn btn-info"></td></tr>
                                    </table>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </form>
<?php } ?>

<center>
    <h1 style="color: black">View Vaccine Availability</h1>
    <table class="table" style="width: 1200px"> <tr>
            <th class="text-black">Sl.no</th>
            <th class="text-black">Vaccine Name</th>
            <th class="text-black">Quantity</th>
            <th class="text-black">Manufacturer Name</th>
            <th class="text-black">Manufactured date</th>
            <th class="text-black">Expire date</th>
            <th class="text-black">Minimum Age</th>
            <th class="text-black">Prize</th>
            <th class="text-black">Date Added</th> 
            <th class="text-black">Action</th> </tr>
        <?php
        // Filter vaccines by the logged-in hospital ID ($hid)
        $q = "SELECT * FROM vaccines WHERE hospital_id='$hid' ORDER BY expire_date ASC";
        $r = select($q);
        $i = 1;
        $today = new DateTime();
        
        foreach ($r as $row) {
            $vaccine_id = $row['vaccine_id'];
            $expire_date_str = $row['expire_date'];
            
            // --- EXPIRATION CHECK ---
            $expire_date = new DateTime($expire_date_str);
            $is_expired = ($expire_date < $today);
            
            // Determine row styling for expired vaccines
            $row_class = $is_expired ? 'table-danger' : '';
            $status_class = $is_expired ? 'text-red' : 'text-black';
        ?>
            <tr class="<?php echo $row_class; ?>">
                <td class="text-black"><?php echo $i++; ?></td>
                <td class="text-black"><?php echo $row['vaccine_name']; ?></td>
                <td class="text-black"><?php echo $row['quantity']; ?></td>
                <td class="text-black"><?php echo $row['manufacturer']; ?></td>
                <td class="text-black"><?php echo $row['manufacturer_date']; ?></td>
                <td class="<?php echo $status_class; ?>"><?php echo $expire_date_str; ?></td>
                <td class="text-black"><?php echo $row['minimum_age']; ?></td>
                <td class="text-black">₹<?php echo number_format($row['cost'], 2); ?></td>
                <td class="text-black"><?php echo $row['date_time']; ?></td>
                
                <td>
                    <?php if ($is_expired) { ?>
                        <a class="btn btn-danger btn-sm" 
                           href="?deid=<?php echo $vaccine_id; ?>" 
                           onclick="return confirm('Are you sure you want to delete this expired vaccine?');">
                            Delete Expired
                        </a>
                    <?php } else { ?>
                        <a class="btn btn-info btn-sm" href="?upid=<?php echo $vaccine_id; ?>">Update</a>
                    <?php } ?>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
    </form>
</center>


<?php include 'footer.php' ?>