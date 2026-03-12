<?php include 'user_header.php' ?>
<div class="main-banner header-text" id="top">
        <div class="Modern-Slider">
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
      <h1>View Events</h1>
<table class="table" style="width: 800px">
    <tr>
        <th>Sl.no</th>
        <th>Hospital Name</th>
        <th>Event</th>
        <th>Description</th>
        <th>Venue</th>
        <th>No of Guest</th>
        <th>Event Date</th>
        <th>Status</th>
    </tr>
    <?php 
    $q="SELECT * FROM EVENTS INNER JOIN hospitals USING(hospital_id)";
    
    $r=select($q);
    $i=1;
    foreach ($r as $row) 
    {
        // Add this condition to check if the status is not 'rejected'
        if ($row['status'] != 'reject') {
            ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row['name'];?>&nbsp;<?php echo $row['place'];?></td>
        <td><?php echo $row['event']; ?></td>
        <td><?php echo $row['description']; ?></td>
        <td><?php echo $row['venue']; ?></td>
        <td><?php echo $row['no_of_guest']; ?></td>
        <td><?php echo $row['event_date']; ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>
        <?php
        }
    }
      ?>
</table> 
</form>
</center>


<?php include 'footer.php' ?>