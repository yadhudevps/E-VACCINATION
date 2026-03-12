<?php include 'admin_header.php' ?>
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
	 <h1>View Health Workers</h1>
<table class="table" style="width: 900px">
	<tr>
		<th>Sl.no</th>
		<th>First Name</th>
		<th>Last Name</th>
		<th>House Name</th>
		<th>Ward</th>
		<th>Place</th>
		<th>Phone</th>
		<th>Email</th>
	</tr>
	<?php 
	$q="SELECT * FROM `health_workers`";
	$r=select($q);
	$i=1;
	foreach ($r as $row) 
	{
		?>
	<tr>
		<td><?php echo $i++; ?></td>
		<td><?php echo $row['first_name']; ?></td>
		<td><?php echo $row['last_name']; ?></td>
		<td><?php echo $row['house_name']; ?></td>
		<td><?php echo $row['ward']; ?></td>
		<td><?php echo $row['place']; ?></td>
		<td><?php echo $row['phone']; ?></td>
		<td><?php echo $row['email']; ?></td>
		<td><a class="btn btn-info" href="admin_assign_workers.php?wid=<?php echo $row['worker_id'] ?>">Assign Duties</a></td>

	</tr>
		<?php
	}
	 ?>
</table> 
</form>
</center>


<?php include 'footer.php' ?>