<?php include 'admin_header.php';
if (isset($_GET['aid'])) 
{
	extract($_GET);
	$q="update containment_zone set status='approve' where zone_id='$aid'";
	update($q);
	alert("approved...!");
	return redirect("admin_view_containment_zones.php");
}
if (isset($_GET['rid'])) 
{
	extract($_GET);
	$q="update containment_zone set status='reject' where zone_id='$rid'";
	update($q);
	alert("rejected...!");
	return redirect("admin_view_containment_zones.php");
}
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
<table class="table" style="width: 700px">
	<tr>
		<th>Sl.no</th>
		<th>Health Worker</th>
		<th>Ward</th>
		<th>Phone</th>
		<th>Place</th>
		<th>Date</th>
		<th>Status</th>
	</tr>
	<?php 
	$q="SELECT *,`containment_zone`.`place` as pplace FROM `containment_zone` INNER JOIN `health_workers` USING(worker_id)";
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
		<td><?php echo $row['date_time']; ?></td>
 		<?php if ($row['status']=="pending") 
 		{
 			?>
 		<td><a href="?aid=<?php echo $row['zone_id'] ?>">Approve</a></td>
 		<td><a href="?rid=<?php echo $row['zone_id'] ?>">Reject</a></td>
 			<?php
 		} else{
 			?>
 		<td><?php echo $row['status']; ?></td>
 			<?php
 		}?>

	</tr>
		<?php
	}
	 ?>
</table>  
</form>
</center>


<?php include 'footer.php' ?>