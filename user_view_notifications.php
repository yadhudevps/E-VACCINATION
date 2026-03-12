<?php include 'user_header.php';

 ?>
<div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
          <!-- Item -->
          <div class="item">
            <div class="img-fill" style="max-height: 400px;min-height: 400px">
                <img src="images/img22.jpg" alt="" style="max-height: 400px;min-height: 400px">
                <div class="text-content">
                  
                  <h5>Vaccination Management</h5>
                 
                </div>
            </div>
          </div>
        </div>
    </div>
    <center>
	  <h1>View Notification</h1>
<table class="table" style="width: 800px">
	<tr>
		<th>Sl.no</th>
		<th>Notification</th>
		<th>Description</th>
		<th>Date</th>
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
	</tr>
		<?php
	}
	 ?>
</table>  
</form>
</center>


<?php include 'footer.php' ?>