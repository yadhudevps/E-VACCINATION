<?php include 'admin_header.php';

?> 
 <div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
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
	 <h1>View Users</h1>
<table class="table" style="width: 900px">
	<tr>
		<th>Sl.no</th>
		<th>First Name</th>
		<th>Last Name</th>
		<th>Gender</th>
		<th>DOB</th>
		<th>House Name</th>
		<th>Place</th>
		<th>Phone</th>
		<th>Email</th>
	</tr>
	<?php 
	$q="SELECT * FROM `users`";
	$r=select($q);
	$i=1;
	foreach ($r as $row) 
	{
		?>
	<tr>
		<td><?php echo $i++; ?></td>
		<td><?php echo $row['first_name']; ?></td>
		<td><?php echo $row['last_name']; ?></td>
		<td><?php echo $row['gender']; ?></td>
		<td><?php echo $row['dob']; ?></td>
		<td><?php echo $row['house_name']; ?></td>
		<td><?php echo $row['place']; ?></td>
		<td><?php echo $row['phone']; ?></td>
		<td><?php echo $row['email']; ?></td>

	</tr>
		<?php
	}
	 ?>
</table> 
</form>
</center>


<?php include 'footer.php' ?>