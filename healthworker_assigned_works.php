<?php include 'healthworker_header.php';
if (isset($_GET['sid'])) 
{
	extract($_GET);
	$q="update duties set status='accepted' where duty_id='$sid'";
	update($q);
	alert("accepted...!");
	return redirect("healthworker_assigned_works.php");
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
	 <h1>View Health Workers</h1>
<table class="table" style="width: 600px">
	<tr>
		<th>Sl.no</th>
		<th>Title</th>
		<th>Description</th>
		<th>Date</th>
		<th>Status</th>
	</tr>
	<?php 
	$q="SELECT * FROM `duties` where worker_id='$wo_id'";
	$r=select($q);
	$i=1;
	foreach ($r as $row) 
	{
		?>
	<tr>
		<td><?php echo $i++; ?></td>
		<td><?php echo $row['title']; ?></td>
		<td><?php echo $row['description']; ?></td>
		<td><?php echo $row['date_time']; ?></td>
		<?php if ($row['status']=="pending") 
		{
			?>
		<td><a href="?sid=<?php echo $row['duty_id'] ?>">Update Status</a></td>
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