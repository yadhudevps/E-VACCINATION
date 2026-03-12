<?php include 'conn.php';
extract($_GET); 
$u_id=$_SESSION['u_id'];
?>

<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <title>E VACCINATION</title>

<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">

    <link rel="stylesheet" href="css/templatemo-breezed.css">

    <link rel="stylesheet" href="css/owl-carousel.css">

    <link rel="stylesheet" href="css/lightbox.css">

    </head>
    
    <body>
    
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>  
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <a href="index.php" class="logo"> 
                          E VACCINATION
                         </a> 
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="user_home.php" class="active">Home</a></li>

                            <li class="scroll-to-section"><a href="user_update_profile.php">My Profile</a></li>

                            <li class="submenu">
                                <a href="javascript:;">View</a>
                                <ul>
                                    <li><a href="user_view_notifications.php">Notifications</a></li>
                                    <li><a href="user_view_vaccine_available_hospitals.php"> Vaccine Available Hospitals</a></li>
                                    <li><a href="user_view_events.php">View event</a></li>
                                    
                                    <li><a href="user_view_my_bookings.php">View Bookings</a></li>
                                </ul>
                            </li>
                            <li class="scroll-to-section"><a href="index.php">Logout</a></li> 
                            </ul>      
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        </nav>
                </div>
            </div>
        </div>
    </header>
    <div id="search">
        <button type="button" class="close">×</button>
        <form id="contact" action="#" method="get">
            <fieldset>
                <input type="search" name="q" placeholder="SEARCH KEYWORD(s)" aria-label="Search through site content">
            </fieldset>
            <fieldset>
                <button type="submit" class="main-button">Search</button>
            </fieldset>
        </form>
    </div>

    
    ```