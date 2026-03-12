<?php include 'user_header.php';

 ?>
<div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill" style="max-height: 400px;min-height: 400px">
                <img src="images/img22.jpg" alt="" style="max-height: 400px;min-height: 400px">
                <div class="text-content">
                  
                  <h5>Covid Care With Vaccination</h5>
                 
                </div>
            </div>
          </div>
        </div>
    </div>
    <center>
	  <h1>View Containment Zone</h1>
<table class="table" style="width: 800px">
	<tr>
		<th>Sl.no</th>
		<th>Health Worker</th>
		<th>Ward</th>
		<th>Phone</th>
		<th>Place</th>
		<th>Place</th>
		<th>Date</th>
		<th>Status</th>
	</tr>
	<?php 
	$q="SELECT *,`containment_zone`.`place` AS pplace FROM `containment_zone` INNER JOIN `health_workers` USING(worker_id) WHERE STATUS='approve'";
	$r=select($q);
	$i=1;
	foreach ($r as $row) 
	{
		?>
	<tr>
		<td><?php echo $i++; ?></td>
		<td><?php echo $row['first_name']; ?>&nbsp;<?php echo $row['last_name']; ?></td>
		<td><?php echo $row['ward']; ?></td>
		<td><?php echo $row['phone']; ?></td>
		<td><?php echo $row['pplace']; ?></td>
		<td><?php echo $row['place']; ?></td>
		<td><?php echo $row['date_time']; ?></td>
 		<td><?php echo $row['status']; ?></td>
	</tr>
		<?php
	}
	 ?>
</table>  
</form>
</center>


<?php include 'footer.php' ?>