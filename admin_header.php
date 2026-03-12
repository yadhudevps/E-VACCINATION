<?php include 'conn.php';
extract($_GET); ?>

<!--  <!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>
<center>
	<a href="adminhome.php">Home</a>
    <a href="admin_manage_health_workers.php">Manage Health Workers</a>
    <a href="admin_assign_duties.php">Assign Duties</a>
    <a href="admin_view_registered_users.php">View Users</a>
    <a href="admin_view_containment_zones.php">View Containment Zones</a>
    <a href="admin_view_events.php">View Events</a>
    <a href="admin_manage_notifications.php">Manage Notification</a>
    <a href="admin_manage_hospitals.php">Manage Hospitals</a>
    <a href="index.php">Logout</a>  -->

<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <title>E VACCINATION</title>

<!--

Breezed Template

https://templatemo.com/tm-543-breezed

-->
    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">

    <link rel="stylesheet" href="css/templatemo-breezed.css">

    <link rel="stylesheet" href="css/owl-carousel.css">

    <link rel="stylesheet" href="css/lightbox.css">

    </head>
    
    <body>
    
    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>  
    <!-- ***** Preloader End ***** -->
    
    
    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                         <a href="index.php" class="logo"> 
                         E VACCINATIONS
                        </a> 
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->

                        <ul class="nav">
                            <li class="scroll-to-section"><a href="adminhome.php" class="active">Home</a></li>
                             <li class="submenu">
                                <a href="javascript:;">Manage</a>
                                <ul>
                                    <!-- <li><a href="admin_manage_health_workers.php">Health Workers</a></li> -->
                                    <li> <a href="admin_manage_notifications.php">Notification</a></li>
                                    <li><a href="admin_manage_hospitals.php">Hospitals</a></li>
                                    <!-- <li><a href="">Blog</a></li> -->
                                </ul>
                            </li>
                            <!-- <li class="scroll-to-section"><a href="admin_assign_duties.php">Assign Duties</a></li> -->
                            <li class="submenu">
                                <a href="javascript:;">View</a>
                                <ul>
                                    <li> <a href="admin_view_registered_users.php">Users</a></li>
                                    <li><a href="admin_view_vaccines.php">Vaccine</a></li>
                                    <li><a href="admin_view_payments.php">Payments</a></li>
                                    <li><a href="admin_view_events.php">Events</a></li>
                                    <!-- <li><a href="">Blog</a></li> -->
                                </ul>
                            </li>
                            <li class="scroll-to-section"> <a href="index.php">Logout</a></li> 
                            <!-- <div class="search-icon">
                                <a href="#search"><i class="fa fa-search"></i></a>
                            </div> -->
                        </ul>        
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->
    
    <!-- ***** Search Area ***** -->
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

    
    <!-- <div class="scroll-down scroll-to-section"><a href="#about"><i class="fa fa-arrow-down"></i></a></div> -->
    <!-- ***** Main Banner Area End ***** -->