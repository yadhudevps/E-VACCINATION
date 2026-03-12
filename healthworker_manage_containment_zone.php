<?php include 'healthworker_header.php';

if (isset($_POST['manage'])) 
{
	extract($_POST);
		$q2="INSERT INTO `containment_zone` VALUES(NULL,'$wo_id','$plc',NOW(),'pending')";
		insert($q2);
		alert("add successfully.....!");
		return redirect("healthworker_manage_containment_zone.php");
}
if(isset($_GET['deid']))
{
	$qq="delete from containment_zone where zone_id='$deid'";
	delete($qq);
	alert("Deleted Successfull");
	return redirect("healthworker_manage_containment_zone.php");
}

 ?>
 <style type="text/css">
 	h1
 	{
 		color: white;
 	}
 	th
 	{
 		color: white;
 	}
 </style>
<!-- ***** Main Banner Area Start ***** -->
    <div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill">
                <img src="images/img22.jpg" alt="">
                <div class="text-content">
                  
              <center>
<form method="post">

	<h1>Manage Containment Zone</h1>
	<table class="table" style="width: 600px">
		<tr>
			<th>Place</th>
			<td><input type="text" name="plc" required="" class="form-control"></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="submit" name="manage" value="Manage" class="btn btn-info"></td>
		</tr>
	</table>
 
                 
                </div>
            </div>
          </div>
          <!-- // Item -->
      </div>
  </div>

 <center>
	  <h1 style="color: black">View Containment Zone</h1>
<table class="table" style="width: 500px">
	<tr>
		<th>Sl.no</th>
		<th>Place</th>
		<th>Date</th>
	</tr>
	<?php 
	$q="select * from containment_zone where worker_id='$wo_id'";
	$r=select($q);
	$i=1;
	foreach ($r as $row) 
	{
		?>
	<tr>
		<td><?php echo $i++; ?></td>
		<td><?php echo $row['place']; ?></td>
		<td><?php echo $row['date_time']; ?></td>
 		<td><a class="btn btn-success" href="?deid=<?php echo $row['zone_id']; ?>">Delete</td>

	</tr>
		<?php
	}
	 ?>
</table>  
</form>
</center>


<?php include 'footer.php' ?>