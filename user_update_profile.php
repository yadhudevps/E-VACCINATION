<?php include 'user_header.php';


$q="select * from users where user_id='$u_id' ";
	$res1=select($q);


if(isset($_POST['update']))
{
	extract($_POST);
	 $qr1="update users set first_name='$fn',last_name='$ln',gender='$gen',dob='$dob',house_name='$hn',place='$pl',phone='$ph',email='$em' where user_id='$u_id'";
	update($qr1);
	alert("Updated Successfull");
	return redirect("user_update_profile.php");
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



      <div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill">
                <img src="images/img22.jpg" alt="">
                <div class="text-content">
                    <center>
<h1>Update Profile</h1>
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
		<th>Gender</th>
		<td><input type="text" value="<?php echo $res1[0]['gender'] ?>" required="" name="gen" class="form-control"></td>
	</tr>
	<tr>
		<th>DOB</th>
		<td><input type="date" value="<?php echo $res1[0]['dob'] ?>" name="dob" required="" class="form-control"></td>
	</tr>
	<tr>
		<th>House Name</th>
		<td><input type="text" value="<?php echo $res1[0]['house_name'] ?>" required="" name="hn" class="form-control"></td>
	</tr>

    <tr>
		<th>Place</th>
		<td><input type="text" value="<?php echo $res1[0]['place'] ?>" required="" name="pl" class="form-control"></td>
	</tr>

    <tr>
		<th>Phone</th>
		<td><input type="text" value="<?php echo $res1[0]['phone'] ?>" required="" name="ph" class="form-control"></td>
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




 
 
</form>
</center>


<?php include 'footer.php' ?>