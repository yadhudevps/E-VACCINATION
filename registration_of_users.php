<?php include 'public_header.php';

if (isset($_POST['register'])) 
{
	extract($_POST);
	$q="insert into login values(null,'$un','$pass','user')";
	$id=insert($q);
	$q1="INSERT INTO `users` VALUES(NULL,'$id','$fn','$ln','$gen','$dat','$hn','$pl','$ph','$em')";
	insert($q1);
	alert("registered");
	return redirect("registration_of_users.php");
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
<div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill" style="background-attachment: fixed;height: 1000px;">
                <img src="images/img33.jpg" alt="" style="background-attachment: fixed;height: 1000px;">
                <div class="text-content">
                 
                 <form method="post">
 	<br><br><br><br>
 	<center>
<h1>Registration Of Users</h1>
<table class="table" style="width: 600px;background-color: rgba(0,0,0);">
	<tr>
		<th>First Name</th>
		<td><input type="text" required="" name="fn" class="form-control"></td>
	</tr>
	<tr>
		<th>Last Name</th>
		<td><input type="text" required="" name="ln" class="form-control"></td>
	</tr>
	<tr>
		<th>Gender</th>
		<td>
			<input type="radio" name="gen" value="male">Male
			<input type="radio" name="gen" value="female">Female
			<!-- <input type="radio" name="gen" value="other">Other -->
		</td>
	</tr>
	<tr>
		<th>DOB</th>
		<td><input type="date" required="" name="dat" class="form-control"></td>
	</tr>
	<tr>
		<th>House Name</th>
		<td><input type="text" required="" name="hn" class="form-control"></td>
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
		<td colspan="2" align="center"><input type="submit" name="register" class="btn btn-info" value="Register"></td>
	</tr>
</table>
</form>
</center>
                  
                </div>
            </div>
          </div>
          <!-- // Item -->
        </div>
    </div>


                <center>
 


<?php include 'footer.php' ?>