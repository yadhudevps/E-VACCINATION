<?php include 'hospital_header.php';

if (isset($_POST['add'])) 
{
	extract($_POST);
	echo $q2="INSERT INTO `events` VALUES(NULL,'$hid','$event','$des','$venue','$nog','$edate',now(),'pending')";
	insert($q2);
	alert("add successfully.....!");
	return redirect("hospital_manage_events.php");
}

if(isset($_POST['update']))
{
	extract($_POST);
	$qr1="update events set event='$event',description='$des',venue='$venue',no_of_guest='$nog',event_date='$edate' where event_id='$upid'";
	update($qr1);
	alert("Updated Successfull");
	return redirect("hospital_manage_events.php");
}

if(isset($_GET['deid']))
{
	$qq="delete from events where event_id='$deid'";
	delete($qq);
	alert("Deleted.....!");
	return redirect("hospital_manage_events.php");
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
 	td
 	{
 		color: white;
 	}
 </style>
  <center>
<form method="post">

	<?php
if(isset($_GET['upid']))
{
	$q="select * from events where event_id='$upid' ";
	$res1=select($q);
?>


      <div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill">
                <img src="images/img22.jpg" alt="">
                <div class="text-content">
                    <center>
<h1>Update Events</h1>
<table class="table" style="width: 600px">

	<tr>
		<th>Events</th>
		<td><input type="text" value="<?php echo $res1[0]['event'] ?>" required="" name="event" class="form-control"></td>
	</tr>
	<tr>
		<th>Description</th>
		<td><input type="text" value="<?php echo $res1[0]['description'] ?>" required="" name="des" class="form-control"></td>
	</tr>
	<tr>
		<th>Venue</th>
		<td><input type="text" value="<?php echo $res1[0]['venue'] ?>" required="" name="venue" class="form-control"></td>
	</tr>
	<tr>
		<th>No Of Guest</th>
		<td><input type="text" value="<?php echo $res1[0]['no_of_guest'] ?>" name="nog" required="" class="form-control"></td>
	</tr>
	<tr>
		<th>Event Date</th>
		<td><input type="date" value="<?php echo $res1[0]['event_date'] ?>" required="" name="edate" class="form-control"></td>
	</tr>
	<tr>
		<td colspan="2" align="center"><input type="submit" class="btn btn-info" name="update" value="Update"></td>
	</tr>
</table>
</center>
                </div>
            </div>
          </div>
          <!-- // Item -->
        </div>
    </div>

<?php
}
else
{
?>  

 <div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill">
                <img src="images/img22.jpg" alt="">
                <div class="text-content">
                     <center>
	<h1>Manage Events</h1>
	<table class="table">
		<tr>
		<th>Event</th>
		<td><input type="text" required="" name="event" class="form-control"></td>
	</tr>
	<tr>
		<th>Description</th>
		<td><input type="text" required="" name="des" class="form-control"></td>
	</tr>
	<tr>
		<th>Venue</th>
		<td><input type="text" required="" name="venue" class="form-control"></td>
	</tr>
	<tr>
		<th>No of Participants</th>
		<td><input type="text" name="nog" required="" class="form-control"></td>
	</tr>
	<tr>
		<th>Event Date</th>
		<td><input type="date" required="" name="edate" class="form-control"></td>
	</tr>
	<tr>
		<td colspan="2" align="center"><input type="submit" name="add" class="btn btn-info" value="Add"></td>
	</tr>
	</table>
</center>
                 
                </div>
            </div>
          </div>
          <!-- // Item -->
        </div>
    </div>

 
 <?php }
?>   
	 <h1 style="color: black;">View Events</h1>
<table class="table" style="width: 900px">
	<tr>
		<th style="color: black;">Sl.no</th>
		<th style="color: black;">Event</th>
		<th style="color: black;">Description</th>
		<th style="color: black;">Venue</th>
		<th style="color: black;">No of Guest</th>
		<th style="color: black;">Event Date</th>
		<th style="color: black;">Status</th>
	</tr>
	<?php 
	$q="SELECT * FROM events where hospital_id='$hid' ORDER BY event_date DESC";
	$r=select($q);
	$i=1;
	foreach ($r as $row) 
	{
		?>
	<tr>
		<td style="color: black;"><?php echo $i++; ?></td>
		<td style="color: black;"><?php echo $row['event']; ?></td>
		<td style="color: black;"><?php echo $row['description']; ?></td>
		<td style="color: black;"><?php echo $row['venue']; ?></td>
		<td style="color: black;"><?php echo $row['no_of_guest']; ?></td>
		<td style="color: black;"><?php echo $row['event_date']; ?></td>
		<td style="color: black;"><?php echo $row['status']; ?></td>
		<td ><a class="btn btn-info" href="?upid=<?php echo $row['event_id']; ?>">Update</td>
 		<td><a class="btn btn-info" href="?deid=<?php echo $row['event_id']; ?>">Delete</td>
	</tr>
		<?php
	}
	 ?>
</table> 
</form>
</center>


<?php include 'footer.php' ?>