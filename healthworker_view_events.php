<?php include 'healthworker_header.php' ;
if (isset($_GET['aid'])) 
{
	extract($_GET);
	$q="update events set worker_id='$wo_id',status='approve' where event_id='$aid'";
	update($q);
	alert("approved...!");
	return redirect("healthworker_view_events.php");
}
if (isset($_GET['rid'])) 
{
	extract($_GET);
	$q="update events set status='reject' where event_id='$rid'";
	update($q);
	alert("rejected...!");
	return redirect("healthworker_view_events.php");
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
	 <h1>View Events</h1>
<table class="table" style="width: 800px">
	<tr>
		<th>Sl.no</th>
		<th>User Name</th>
		<th>Event</th>
		<th>Description</th>
		<th>Venue</th>
		<th>No of Guest</th>
		<th>Event Date</th>
		<th>Status</th>
	</tr>
	<?php 
	$q="SELECT * FROM EVENTS INNER JOIN users USING(user_id)";
	$r=select($q);
	$i=1;
	foreach ($r as $row) 
	{
		?>
	<tr>
		<td><?php echo $i++; ?></td>
		<td><?php echo $row['first_name'];?>&nbsp;<?php echo $row['last_name'];?></td>
		<td><?php echo $row['event']; ?></td>
		<td><?php echo $row['description']; ?></td>
		<td><?php echo $row['venue']; ?></td>
		<td><?php echo $row['no_of_guest']; ?></td>
		<td><?php echo $row['event_date']; ?></td>
		<?php if ($row['status']=="pending") 
 		{
 			?>
 		<td><a href="?aid=<?php echo $row['event_id'] ?>">Approve</a></td>
 		<td><a href="?rid=<?php echo $row['event_id'] ?>">Reject</a></td>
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