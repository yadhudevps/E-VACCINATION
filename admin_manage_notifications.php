<?php include 'admin_header.php';

if (isset($_POST['manage'])) 
{
	extract($_POST);
		$q2="INSERT INTO `notifications` VALUES(NULL,'$not','$dis',NOW())";
		insert($q2);
		alert("add successfully.....!");
		return redirect("admin_manage_notifications.php");
}
if(isset($_POST['update']))
{
	extract($_POST);
	$qr1="update notifications set title='$not',description='$des' where notification_id='$upid'";
	update($qr1);
	alert("Updated Successfull");
	return redirect("admin_manage_notifications.php");

}
if(isset($_GET['deid']))
{
	$qq="delete from notifications where notification_id='$deid'";
	delete($qq);
	alert("Deleted Successfull");
	return redirect("admin_manage_notifications.php");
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

  <center>
<form method="post">

	<?php
if(isset($_GET['upid']))
{
	$q="select * from notifications where notification_id='$upid' ";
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
                 <h1 >Update Notification</h1>
<table class="table" style="width: 600px">
	<tr>
		<th>Notification</th>
		<td><input type="text" class="form-control" name="not" value="<?php echo $res1[0]['title'] ?>" required></td>
	</tr>
	<tr>
		<th>Description</th>
		<td><input type="text" name="des" class="form-control" value="<?php echo $res1[0]['description'] ?>" required></td>
	</tr>
	<tr>
		<td colspan="2" align="center"><input type="submit" class="btn btn-primary" name="update" value="Update"></td>
	</tr>
</table>
     </center>            
                </div>
            </div>
          </div>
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
	<h1>Manage Notifications</h1>
	<table class="table">
		<tr>
			<th>Notification</th>
			<td><input type="text" name="not" required="" class="form-control"></td>
		</tr>
		<tr>
			<th>Discription</th>
			<td><input type="text" name="dis" required="" class="form-control"></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="submit" name="manage" value="Add" class="btn btn-info"></td>
		</tr>
	</table>
         </center>        
                </div>
            </div>
          </div>
        </div>
    </div> 




 <?php }
?> 
	  <h1 class="table">View Notification</h1>
<table class="table" style="width: 800px">
	<tr>
		<th style="color: black;">Sl.no</th>
		<th style="color: black;">Notification</th>
		<th style="color: black;">Description</th>
		<th style="color: black;">Date</th>
	</tr>
	<?php 
	$q="select * from notifications";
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
		<td><a class="btn btn-info" href="?upid=<?php echo $row['notification_id']; ?>">Update</td>
 		<td><a class="btn btn-success" href="?deid=<?php echo $row['notification_id']; ?>">Delete</td>

	</tr>
		<?php
	}
	 ?>
</table>  
</form>
</center>


<?php include 'footer.php' ?>