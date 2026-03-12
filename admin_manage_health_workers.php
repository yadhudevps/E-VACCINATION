<?php include 'admin_header.php';

if (isset($_POST['manage'])) 
{
	extract($_POST);
	echo$q="insert into login values(null,'$un','$pass','health worker')";
	$id=insert($q);
	echo $q2="INSERT INTO `health_workers` VALUES(NULL,'$id','$fn','$ln','$hn','$ward','$pl','$ph','$em')";
	insert($q2);
	alert("add successfully.....!");
	return redirect("admin_manage_health_workers.php");
}

if(isset($_POST['update']))
{
	extract($_POST);
	$qr1="update health_workers set first_name='$fn',last_name='$ln',house_name='$hn',ward='$ward',place='$pl',phone='$ph',email='$em' where worker_id='$upid'";
	update($qr1);
	alert("Updated Successfull");
	return redirect("admin_manage_health_workers.php");
}

if(isset($_GET['deid']))
{
	$qq="delete from health_workers where login_id='$deid'";
	delete($qq);
	$q="delete from login where login_id='$deid'";
	delete($q);
	alert("Deleted.....!");
	return redirect("admin_manage_health_workers.php");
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
<form method="post" enctype="multipart/form-data">

	<?php
if(isset($_GET['upid']))
{
	$q="select * from health_workers where worker_id='$upid' ";
	$res1=select($q);
?>
   <div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill" style="background-attachment: fixed;height: 1000px;">
                <img src="images/img22.jpg" alt="" style="background-attachment: fixed;height: 1000px;">
                <div class="text-content">
    <center>            
                  <h1>Update Health Workers</h1>
<table class="table" style="width: 600px">

	<tr>
		<th>First Name</th>
		<td><input type="text" value="<?php echo $res1[0]['first_name'] ?>" required="" name="fn" class="form-control"></td>
	</tr>
	<tr>
		<th>Last Name</th>
		<td><input type="text" value="<?php echo $res1[0]['last_name'] ?>" required="" name="ln" class="form-control"></td>
	</tr>
	<tr>
		<th>House Name</th>
		<td><input type="text" value="<?php echo $res1[0]['house_name'] ?>" required="" name="hn" class="form-control"></td>
	</tr>
	<tr>
		<th>Ward</th>
		<td><input type="text" value="<?php echo $res1[0]['ward'] ?>" name="ward" required="" class="form-control"></td>
	</tr>
	<tr>
		<th>Place</th>
		<td><input type="text" value="<?php echo $res1[0]['place'] ?>" required="" name="pl" class="form-control"></td>
	</tr>
	<tr>
		<th>Phone</th>
		<td><input type="text" value="<?php echo $res1[0]['phone'] ?>"  pattern="[0-9]{10}" required="" name="ph" class="form-control"></td>
	</tr>
	<tr>
		<th>Email</th>
		<td><input type="email" value="<?php echo $res1[0]['email'] ?>" required="" name="em" class="form-control"></td>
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
           <div class="img-fill" style="background-attachment: fixed;height: 1000px;">
                <img src="images/img22.jpg" alt="" style="background-attachment: fixed;height: 1000px;">
                <div class="text-content">
                  
                  <h1>Manage Health Workers</h1>
	<table class="table">
		<tr>
		<th>First Name</th>
		<td><input type="text" required="" name="fn" class="form-control"></td>
	</tr>
	<tr>
		<th>Last Name</th>
		<td><input type="text" required="" name="ln" class="form-control"></td>
	</tr>
	<tr>
		<th>House Name</th>
		<td><input type="text" required="" name="hn" class="form-control"></td>
	</tr>
	<tr>
		<th>Ward</th>
		<td><input type="text" name="ward" required="" class="form-control"></td>
	</tr>
	<tr>
		<th>Place</th>
		<td><input type="text" required="" name="pl" class="form-control"></td>
	</tr>
	<tr>
		<th>Phone</th>
		<td><input type="text"  pattern="[0-9]{10}" required="" name="ph" class="form-control"></td>
	</tr>
	<tr>
		<th>Email</th>
		<td><input type="email" required="" name="em" class="form-control"></td>
	</tr>
	<tr>
		<th>User name</th>
		<td><input type="text" required="" name="un" class="form-control"></td>
	</tr>
	<tr>
		<th>Password</th>
		<td><input type="password" required="" name="pass" class="form-control"></td>
	</tr>
	<tr>
		<td colspan="2" align="center"><input type="submit" name="manage" class="btn btn-info" value="Manage"></td>
	</tr>
	</table>
                 
                </div>
            </div>
          </div>
          <!-- // Item -->
        </div>
    </div>
 
	
 
 <?php }
?>   
	 <h1 style="color: black">View Health Workers</h1>
<table class="table" style="width: 500px">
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
	$q="SELECT * FROM `health_workers` inner join login using(login_id)";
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
		<td><a class="btn btn-info" href="?upid=<?php echo $row['worker_id']; ?>">Update</td>
 		<td><a class="btn btn-info" href="?deid=<?php echo $row['login_id']; ?>">Delete</td> 

	</tr>
		<?php
	}
	 ?>
</table> 
</form>
</center>


<?php include 'footer.php' ?>