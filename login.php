<?php include 'public_header.php';
if (isset($_POST['login'])) 
{
	extract($_POST);
	$q="select * from login where username='$un' and password='$pass'";
	$r=select($q);
	if (sizeof($r)>0) 
	{
		$_SESSION['logid']=$r[0]['login_id'];
		$logid=$_SESSION['logid'];
		if ($r[0]['usertype']=="admin") 
		{
			alert("login successfully...!");
			return redirect("adminhome.php");
		}
		else if ($r[0]['usertype']=="health worker") 
		{
			echo $q="select * from health_workers where login_id='$logid'";
			$res=select($q);
			if (sizeof($res)>0) 
			{
				echo $_SESSION['woid']=$res[0]['worker_id'];
				echo $wo_id=$_SESSION['woid'];
			}
			alert("login successfully....!");
			return redirect("healthworker_home.php");
		}
		elseif ($r[0]['usertype']=="user") 
		{
		$q="select * from users where login_id='$logid'";
			$res=select($q);
			if (sizeof($res)>0) 
			{
				$_SESSION['u_id']=$res[0]['user_id'];
				$u_id=$_SESSION['u_id'];
			}
			alert("login successfully....!");
			return redirect("user_home.php");
		}
			elseif ($r[0]['usertype']=="hospitals") 
		{
			echo $q="select * from hospitals where login_id='$logid'";
			$res=select($q);
			if (sizeof($res)>0) 
			{
				$_SESSION['hid']=$res[0]['hospital_id'];
				$hid=$_SESSION['hid'];
			}
			alert("login successfully....!");
			return redirect("hospital_home.php");
		}
	}
	else
	{
		alert("invalid username or password");
	}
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
                  
                    <form method="post">
	<center>
	<h1>Login Form</h1>
	<table class="table" style="width: 600px;background-color: rgba(0,0,0);">
		<tr>
			<th>User Name</th>
			<td><input type="text" required="" name="un" class="form-control"></td>
		</tr>
		<tr>
			<th>Password</th>
			<td><input type="password" required name="pass" class="form-control"></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="submit" class="btn btn-success" name="login" value="Login"></td>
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