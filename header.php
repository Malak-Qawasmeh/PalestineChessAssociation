<!DOCTYPE html>
<?php
include "config.php";

if($_GET['action']=="logout")
{
  session_destroy();
  sleep(1);
  header("Location: index.php");
  exit(); 
}
?>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>جمعية فلسطين للشطرنج</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="assets/lib/lightbox/css/lightbox.min.css" rel="stylesheet">
        <link href="assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="assets/css/style.css" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/css/font-style.css">
        
    </head>

    <body>

        <!-- Spinner Start >
        <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" role="status"></div>
        </div>
        <!-- Spinner End -->
        
        <?php include "firebase_listener.php";?>


        <!-- Navbar start -->
        <div class="container-fluid fixed-top">
            <div class="container topbar bg-primary d-none d-lg-block" dir="rtl" >
                <div class="d-flex justify-content-between">
                    <div class="top-info ps-1 " style="font-size:1.1em;font-weight:bold;">
                        <small class="me-1"><i class="fas fa-map-marker-alt me-1 text-secondary"></i> <a href="#" class="text-white">فلسطين</a></small>
                       
                    </div>
                    <div class="top-link " style="color:white;" >
                        اهلا وسهلا بك في جمعية فلسطين للشطرنج
                    </div>
                </div>
            </div>
            <div class="container px-0">
                <nav class="navbar navbar-light bg-white navbar-expand-xl" dir="rtl" >
                   
                    <a href="index.php" class="navbar-brand">
                    
                    <?php
                    if($_SESSION['account_type']!=1 )
                    {
                    ?>
                    <h1 class="text-primary " style="font-size:1.3em;">
          
          جمعية فلسطين للشطرنج
                    </h1>
                    <?php
                    }
                    else
                    {
                    ?>
                    <!--strong>ادارة الموقع</strong-->
                    <?php
                    }
                    ?>
                    
                    </a>
                    <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars text-primary"></span>
                    </button>

                    <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                        <div class="navbar-nav mx-auto">
                            <a href="index.php" class="nav-item nav-link active text-primary">الرئيسية</a>
                            <a href="startup_chess.php" class="nav-item nav-link active text-primary">تعلم أساسيات</a>

                            <div class="nav-item " >
                                <a href="#"  class="nav-link dropdown-toggle text-primary" data-bs-toggle="dropdown"> الكادر</a>
                                <div class="dropdown-menu m-0 rounded-0" style="text-align:right;background:#fff !important;" dir="rtl">
                                    <a href="special_role.php?search=yes&role=admin_association" class="dropdown-item"> أعضاء الهيئة التأسيسية</a>
                                    <a href="special_role.php?search=yes&role=referee" class="dropdown-item">المحكمين</a>
                                    <a href="special_role.php?search=yes&role=player" class="dropdown-item">اللاعبين</a>


                                </div>
                            </div>
                            

                            <?php
                            if($_SESSION['account_type']==1 )
                            {
                            ?>
                            <a href="posts.php" class="nav-item nav-link text-primary">المنشورات</a>
                            <?php
                            }
                            ?>

                            

                            
                            <?php
                            if($_SESSION['account_type']==1 || $_SESSION['account_type']==2)
                            {
                            
                              
                            ?>
                            
                            
                            
                            <a href="ai_iframe.php"  class="nav-item nav-link text-primary">
                                تحليل المباراة
                            </a>
                            
                            <a href="my_account.php"  class="nav-item nav-link text-primary">
                                حسابي
                            </a>
                            <?php
                            }
                            ?>
                            
                            <?php
                            if($_SESSION['account_type']==1)
                            {
                            ?>

                            <a href="city.php" class="nav-item nav-link text-primary">
                                مدن
                            </a>

                            <a href="adv.php" class="nav-item nav-link text-primary">
                                اعلانات
                            </a>
                            <a href="users.php" class="nav-item nav-link text-primary">
                                مستخدمون
                            </a>
                            <a href="site_setting.php" class="nav-item nav-link text-primary">
                                بيانات الجمعية
                            </a>

                            <?php
                            }
                            ?>
                            
                            <?php
                            if(empty($_SESSION['account_type']))
                            {
                            ?>
                            <a href="about_us.php" class="nav-item nav-link text-primary">حولنا</a>
                            <a href="signup.php" class="nav-item nav-link text-primary">انشاء حساب</a>
                            <a href="signin.php" class="nav-item nav-link text-primary">تسجيل دخول</a>
                            <?php
                            }
                            ?>
                            
                            <?php
                            if($_SESSION['account_type']==1 || $_SESSION['account_type']==2)
                            {
                            ?>
                            <a id="notification_bell" href="received_orders.php" style="display:none;" onclick="manageTag('notifications/<?php echo $_SESSION['user_id'];?>', 'set',0);" class="position-relative me-4 my-auto" title="طلبات جديدة واردة" >
                                <i class="fa fa-bell fa-2x"></i>
                                <span id="notification" class="position-absolute bg-secondary rounded-circle d-flex align-items-center justify-content-center text-dark px-1" style="top: -5px; right: 15px; height: 20px; min-width: 20px;"></span>
                            </a>
                            <a href="?action=logout" class="nav-item nav-link" style="color:#e30000;">خروج</a>
                            <?php
                            }
                            ?>

                        </div>
                            
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->

