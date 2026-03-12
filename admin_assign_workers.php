<?php include 'admin_header.php';

if (isset($_POST['assign'])) 
{
	extract($_POST);
		$q2="INSERT INTO `duties` VALUES(NULL,'$wid','$tit','$des',NOW(),'pending')";
		insert($q2);
		alert("add successfully.....!");
		return redirect("admin_assign_duties.php");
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
 <div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill">
                <img src="images/img22.jpg" alt="">
                <div class="text-content">
                  
                   <center>
<form method="post">
	<h1>Assign Duties</h1>
	<table class="table">
		<tr>
			<th>Title</th>
			<td><input type="text" name="tit" required="" class="form-control"></td>
		</tr>
		<tr>
			<th>Discription</th>
			<td><input type="text" name="des" required="" class="form-control"></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="submit" name="assign" value="Assign" class="btn btn-info"></td>
		</tr>
	</table>
 
</form>
</center>
                 
                </div>
            </div>
          </div>
        </div>
    </div>

 


<?php include 'footer.php' ?>