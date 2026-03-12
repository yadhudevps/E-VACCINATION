<?php include 'admin_header.php';

// require 'vendor/autoload.php';
// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// require 'PHPMailer/src/Exception.php';
// require 'PHPMailer/src/PHPMailer.php';
// require 'PHPMailer/src/SMTP.php';

// if (isset($_POST['manage'])) 
// {
//     extract($_POST);    
//     echo $q="insert into login values(null,'$un','$pass','hospitals')";
//     $id=insert($q);
//     echo $q2="INSERT INTO `hospitals` VALUES(NULL,'$id','$hos','$pl','$lm','$ph','$em','$logo','$licence_number','$google_location')";
//     insert($q2);
//     // --- Start of new email automation code ---

//     // Load PHPMailer classes
//     require 'path/to/PHPMailer/src/PHPMailer.php';
//     require 'path/to/PHPMailer/src/SMTP.php';
//     require 'path/to/PHPMailer/src/Exception.php';

//     use PHPMailer\PHPMailer\PHPMailer;
//     use PHPMailer\PHPMailer\Exception;

//     $mail = new PHPMailer(true);

//     try {
//         // Server settings
//         $mail->isSMTP();                                            // Send using SMTP
//         $mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
//         $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
//         $mail->Username   = 'yadhudevkmm@gmail.com';                 // SMTP username
//         $mail->Password   = 'yadhuyadhudevdev@1';                    // SMTP password
//         $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption
//         $mail->Port       = 587;                                    // TCP port to connect to

//         // Recipients
//         $mail->setFrom('yadhudevkmm@gmail.com', 'Admin');
//         $mail->addAddress($em);                                     // Add a recipient (the hospital's email)

//         // Content
//         $mail->isHTML(true);                                        // Set email format to HTML
//         $mail->Subject = 'Your Account Details for e-Vaccination System';
//         $mail->Body    = "
//             <h1>Welcome to the e-Vaccination System!</h1>
//             <p>Your hospital account has been successfully created. Here are your login details:</p>
//             <ul>
//                 <li><strong>Username:</strong> {$un}</li>
//                 <li><strong>Password:</strong> {$pass}</li>
//             </ul>
//             <p>Please log in and update your profile information.</p>
//         ";

//         $mail->send();
//         alert("Account added and details sent to hospital email.");
//     } catch (Exception $e) {
//         alert("Account added, but message could not be sent. Mailer Error: {$mail->ErrorInfo}");
//     }

//     // --- End of new email automation code ---

//     alert("add successfully.....!");
//     return redirect("admin_manage_hospitals.php");
// }


if (isset($_POST['manage'])) 
{
    extract($_POST);    
    echo $q="insert into login values(null,'$un','$pass','hospitals')";
    $id=insert($q);
    echo $q2="INSERT INTO `hospitals` VALUES(NULL,'$id','$hos','$pl','$lm','$ph','$em','$logo','$licence_number','$google_location')";
    insert($q2);
    alert("add successfully.....!");
    return redirect("admin_manage_hospitals.php");
}

if(isset($_POST['update']))
{
    extract($_POST);
    echo $qr1="update hospitals set name='$hos',place='$pl',landmark='$lm',phone='$ph',email='$em',logo='$logo',licence_number='$licence_number',google_location='$google_location' where hospital_id='$upid'";
    update($qr1);
    alert("Updated Successfull");
    return redirect("admin_manage_hospitals.php");
}

if(isset($_GET['deid']))
{
    $qq="delete from hospitals where login_id='$deid'";
    delete($qq);
    $q="delete from login where login_id='$deid'";
    delete($q);
    alert("Deleted.....!");
    return redirect("admin_manage_hospitals.php");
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
        $q="select * from hospitals where hospital_id='$upid' ";
        $res1=select($q);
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
            <div class="item">
                <div class="img-fill" style="background-attachment: fixed;height: 1000px;">
                    <img src="images/img22.jpg" alt="" style="background-attachment: fixed;height: 1000px;">
                    <div class="text-content">
                        <center>
                            <h1>Update Hospital</h1>
                            <table class="table" style="width: 500px">
                                <tr>
                                    <th>Hospital Name</th>
                                    <td><input type="text" value="<?php echo $res1[0]['name'] ?>" required="" name="hos" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Place</th>
                                    <td><input type="text" value="<?php echo $res1[0]['place'] ?>" required="" name="pl" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Land Mark</th>
                                    <td><input type="text" value="<?php echo $res1[0]['landmark'] ?>" required="" name="lm" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td><input type="text" value="<?php echo $res1[0]['phone'] ?>" pattern="[0-9]{10}" required="" name="ph" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><input type="email" value="<?php echo $res1[0]['email'] ?>" required="" name="em" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Logo URL</th>
                                    <td><input type="text" value="<?php echo $res1[0]['logo'] ?>" required="" name="logo" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Hospital Licence Number</th>
                                    <td><input type="text" value="<?php echo $res1[0]['licence_number'] ?>" required="" name="licence_number" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Google Location URL</th>
                                    <td><input type="text" value="<?php echo $res1[0]['google_location'] ?>" required="" name="google_location" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td colspan="2" align="center"><input type="submit" class="btn btn-info" name="update" value="Update"></td>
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
            <div class="item">
                <div class="img-fill" style="background-attachment: fixed;height: 1000px;">
                    <img src="images/img22.jpg" alt="" style="background-attachment: fixed;height: 1000px;">
                    <div class="text-content">
                        <center>
                            <h1>Manage Hospitals</h1>
                            <table class="table">
                                <tr>
                                    <th>Hospital Name</th>
                                    <td><input type="text" required="" name="hos" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Place</th>
                                    <td><input type="text" required="" name="pl" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>LandMark</th>
                                    <td><input type="text" required="" name="lm" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td><input type="text" pattern="[0-9]{10}" required="" name="ph" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><input type="email" required="" name="em" class="form-control"></td>
                                </tr>
                                <tr>
                                    <th>Logo URL</th>
                                    <td><input type="text" name="logo" class="form-control" placeholder="Enter Logo URL"></td>
                                </tr>
                                <tr>
                                    <th>Hospital Licence Number</th>
                                    <td><input type="text" name="licence_number" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <th>Google Location URL</th>
                                    <td><input type="text" name="google_location" class="form-control" placeholder="Enter Google Location URL"></td>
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
                                    <td colspan="2" align="center"><input type="submit" name="manage" class="btn btn-info" value="Create"></td>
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
    ?> 
    <h1 style="color: Black">View Hospitals</h1>
    <table class="table" style="width: 500px">
        <tr>
            <th style="color: black;">Sl.no</th>
            <th style="color: black;">Logo</th>
            <th style="color: black;">Hospital Name</th>
            <th style="color: black;">Place</th>
            <th style="color: black;">LandMark</th>
            <th style="color: black;">Phone</th>
            <th style="color: black;">Email</th>
            <th style="color: black;">Licence Number</th>
            <th style="color: black;">Google Location</th>
            <th style="color: black;">Action</th>
        </tr>
        <?php 
        $q="SELECT * FROM `hospitals` inner join login using(login_id)";
        $r=select($q);
        $i=1;
        foreach ($r as $row) 
        {
        ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><img src="<?php echo $row['logo']; ?>" alt="Hospital Logo" style="width: 50px; height: 50px;"></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['place']; ?></td>
            <td><?php echo $row['landmark']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['licence_number']; ?></td>
            <td><a href="<?php echo $row['google_location']; ?>" target="_blank">View on Map</a></td>
            <td>
                <a class="btn btn-info" href="?upid=<?php echo $row['hospital_id']; ?>">Update</a>
                <a class="btn btn-info" href="?deid=<?php echo $row['login_id']; ?>">Delete</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</form>
</center>

<?php include 'footer.php' ?>