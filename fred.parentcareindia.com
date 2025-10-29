<!DOCTYPE html>
<html class="no-js">
    <head>
        <!-- Basic Page Needs
        ================================================== -->
        <meta charset="utf-8">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <link rel="icon" type="image/png" href="images/favicon.png">
        <title>Parent Care India</title>
        <meta name="description" content="">
        <meta name="keywords" content="">
        <meta name="author" content="">
        <!-- Mobile Specific Metas
        ================================================== -->
        <meta name="format-detection" content="telephone=no">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <!-- Template CSS Files
        ================================================== -->
        <!-- Twitter Bootstrs CSS -->
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <!-- Ionicons Fonts Css -->
        <link rel="stylesheet" href="css/ionicons.min.css">
        <!-- animate css -->
        <link rel="stylesheet" href="css/animate.css">
        <!-- Hero area slider css-->
        <link rel="stylesheet" href="css/slider.css">
        <!-- owl craousel css -->
        <link rel="stylesheet" href="css/owl.carousel.css">
        <link rel="stylesheet" href="css/owl.theme.css">
        <link rel="stylesheet" href="css/jquery.fancybox.css">
        <!-- template main css file -->
        <link rel="stylesheet" href="css/main.css">
        <!-- responsive css -->
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="css/columns.css">
        
        <!-- Template Javascript Files
        ================================================== -->
        <!-- modernizr js -->
        <script src="js/vendor/modernizr-2.6.2.min.js"></script>
        <!-- jquery -->
        <script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
        <!-- owl carouserl js -->
        <script src="js/owl.carousel.min.js"></script>
        <!-- bootstrap js -->

        <script src="js/bootstrap.min.js"></script>
        <!-- wow js -->
        <script src="js/wow.min.js"></script>
        <!-- slider js -->
        <script src="js/slider.js"></script>
        <script src="js/jquery.fancybox.js"></script>
        <!-- template main js -->
        <script src="js/main.js"></script>
    </head>
    <body>
        <section id="header">
            <script>
                $("#header").load("nav.html");
            </script>
        </section> 


        <!-- 
        ================================================== 
            Global Page Section Start
        ================================================== -->
        <section class="global-page-header">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="block">
                            <h2>About Us</h2>
                            <ol class="breadcrumb">
                                <li>
                                    <a href="index.html">
                                        <i class="ion-ios-home"></i>
                                        Home
                                    </a>
                                </li> 
                                <li class="active">About</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 
        ================================================== 
            Company Description Section Start
        ================================================== -->
        <section class="company-description">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 wow fadeInLeft" data-wow-delay=".3s" >
                        <img src="images/about/about-company.jpg" alt="" class="img-responsive">
                    </div>
                    <div class="col-md-6">
                        <div class="block">
                            <h3 class="subtitle wow fadeInUp" data-wow-delay=".3s" data-wow-duration="500ms">Why We are Different</h3>
                            <p  class="wow fadeInUp" data-wow-delay=".5s" data-wow-duration="500ms">
                                At Parent Care India we take pride in providing exceptional services and care to our clients. We continually develop and measure our performance to ensure we are up-to-date with the latest innovations in the services we focus on. It is our goal to exceed your expectations at every opportunity.
                            </p>
                            
                            <h3 class="subtitle wow fadeInUp" data-wow-delay=".3s" data-wow-duration="500ms">At the heart of all we do</h3>
                            <p  class="wow fadeInUp" data-wow-delay=".7s" data-wow-duration="500ms">    
                                We put our client at the heart of all we do, offering an open and transparent client-led journey at each opportunity. We strive to ensure the service we offer and the care we provide is of the very highest quality.
                            </p>
                            <h3 class="subtitle wow fadeInUp" data-wow-delay=".3s" data-wow-duration="500ms">Your Parent Care India team</h3>
                            <p  class="wow fadeInUp" data-wow-delay=".7s" data-wow-duration="500ms"> 
                                Our professional team has access to industry-leading training and we are fully equipped and supported to deliver the quality service you expect. Our aim is to exceed the highest standards you would normally expect from a service provider like us. We regularly review our methods annually to ensure that we are continually compliant and provide you with care services that delight you.
                            </p>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- 
        ================================================== 
            Company Feature Section Start
        ================================================== -->
        <section class="about-feature clearfix">
            <div class="container-fluid">
                <div class="row">
                    <div class="block about-feature-1 wow fadeInDown" data-wow-duration="500ms" data-wow-delay=".3s">
                        <h2>
                        Why Choose Us
                        </h2>
                        <p>
                                We put our client at the heart of all we do, offering an open and transparent client-led journey at each opportunity. We strive to ensure the service we offer and the care we provide is of the very highest quality.
                        </p>
                    </div>
                    <div class="block about-feature-2 wow fadeInDown" data-wow-duration="500ms" data-wow-delay=".5s">
                        <h2 class="item_title">
                        What You Get
                        </h2>
                        <p>
                            Our mission is to provide exceptional services in an environment of trust and compassion. Here at Parent Care India, we strive for the best outcome, every time, and believe that "each client is our only client". Everyone here at PArent Care India is committed to working diligently to provide the excellent services that our clients have grown accustomed to.
                        </p>
                    </div>
                    <div class="block about-feature-3 wow fadeInDown" data-wow-duration="500ms" data-wow-delay=".7s">
                        <h2 class="item_title">
                        Our Assurance
                        </h2>
                        <p>
                            On a daily basis, we strive to perform in a way that is worthy of your confidence when entrusting us with your care needs. That’s why our management, staff, technicians, administrators and our entire team work together to make your experience at Parent Care India the best it can be. We are committed to providing exceptional care with a personal touch which is extended to our patients’ family members, loved ones, and friends as we recognize great service is a team effort.
                        </p>
                    </div>
                </div>
            </div>
        </section>


        <!-- 
        ================================================== 
            Team Section Start
        ================================================== -->
        <section id="team">
            <div class="container">
                <div class="row">
                    <h2 class="subtitle text-center">Meet The Team</h2>
                    <div class="col-md-3">
                        <div class="team-member wow fadeInLeft" data-wow-duration="500ms" data-wow-delay=".3s">
                            <div class="team-img">
                                <img src="images/team/team-1.jpg" class="team-pic" alt="">
                            </div>
                            <h3 class="team_name">Dr. Murugesh Velayudham</h3>
                            <p class="team_designation">Senior Partner</p>
                            <p class="team_text">joined our practice on 1st May 16, he has a special interest in minor surgery and all services provided by the practice.</p>
                            <p class="social-icons">
                                <a href="#" class="facebook" target="_blank"><i class="ion-social-facebook-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-twitter-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-linkedin-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-googleplus-outline"></i></a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="team-member wow fadeInLeft" data-wow-duration="500ms" data-wow-delay=".5s">
                            <div class="team-img">
                                <img src="images/team/team-2.jpg" class="team-pic" alt="">
                            </div>
                            <h3 class="team_name">Dr. Patel</h3>
                            <p class="team_designation">General Practioner</p>
                            <p class="team_text">Has been with the practice since 1986. Dr. Patel has special interests in minor surgery, child health and also all services provided by the practice.</p>
                            <p class="social-icons">
                                <a href="#" class="facebook" target="_blank"><i class="ion-social-facebook-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-twitter-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-linkedin-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-googleplus-outline"></i></a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="team-member wow fadeInLeft" data-wow-duration="500ms" data-wow-delay=".7s">
                            <div class="team-img">
                                <img src="images/team/team-3.jpg" class="team-pic" alt="">
                            </div>
                            <h3 class="team_name">Dr. Memon</h3>
                            <p class="team_designation">ENT Specialist</p>
                            <p class="team_text">Joined the practice in 2007. Dr. Memon is an ENT specialist. </p>
                            <p class="social-icons">
                                <a href="#" class="facebook" target="_blank"><i class="ion-social-facebook-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-twitter-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-linkedin-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-googleplus-outline"></i></a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="team-member wow fadeInLeft" data-wow-duration="500ms" data-wow-delay=".9s">
                            <div class="team-img">
                                <img src="images/team/team-4.jpg" class="team-pic" alt="">
                            </div>
                            <h3 class="team_name">Dr. Khandavalli</h3>
                            <p class="team_designation">General Practioner - Lady</p>
                            <p class="team_text">Joined the practice in 2015. Please see the home page for the sessions that she is available.</p>
                            <p class="social-icons">
                                <a href="#" class="facebook" target="_blank"><i class="ion-social-facebook-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-twitter-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-linkedin-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-googleplus-outline"></i></a>
                            </p>
                        </div>
                    </div>
                    </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="team-member wow fadeInLeft" data-wow-duration="500ms" data-wow-delay=".9s">
                            <div class="team-img">
                                <img src="images/team/team-4.jpg" class="team-pic" alt="">
                            </div>
                            <h3 class="team_name">Dr. Johann</h3>
                            <p class="team_designation">General Practioner</p>
                            <p class="team_text">Joined the practice in November 2016.  Please see the homepage for the sessions he is available.</p>
                            <p class="social-icons">
                                <a href="#" class="facebook" target="_blank"><i class="ion-social-facebook-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-twitter-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-linkedin-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-googleplus-outline"></i></a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="team-member wow fadeInLeft" data-wow-duration="500ms" data-wow-delay=".9s">
                            <div class="team-img">
                                <img src="images/team/team-4.jpg" class="team-pic" alt="">
                            </div>
                            <h3 class="team_name">Patricia Craven</h3>
                            <p class="team_designation">Practise Nurse</p>
                            <p class="team_text">Patricia Craven runs a number of in-house clinics, specially trained in Asthma, Diabetes and Heart Disease and many other services for the patients. </p>
                            <p class="social-icons">
                                <a href="#" class="facebook" target="_blank"><i class="ion-social-facebook-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-twitter-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-linkedin-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-googleplus-outline"></i></a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="team-member wow fadeInLeft" data-wow-duration="500ms" data-wow-delay=".9s">
                            <div class="team-img">
                                <img src="images/team/team-4.jpg" class="team-pic" alt="">
                            </div>
                            <h3 class="team_name">Teresa O'Brien</h3>
                            <p class="team_designation">Nurse Practioner</p>
                            <p class="team_text">Teresa O'Brien joined our practice on 2nd May 16.  Please see the home page for the sessions that she is available. Hilary Milne joined the practice in September 16.  Please see the home page for the sessions that she is available.</p>
                            <p class="social-icons">
                                <a href="#" class="facebook" target="_blank"><i class="ion-social-facebook-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-twitter-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-linkedin-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-googleplus-outline"></i></a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="team-member wow fadeInLeft" data-wow-duration="500ms" data-wow-delay=".9s">
                            <div class="team-img">
                                <img src="images/team/team-4.jpg" class="team-pic" alt="">
                            </div>
                            <h3 class="team_name">Mary Creer</h3>
                            <p class="team_designation">Practise Manager</p>
                            <p class="team_text">Mary Creer - Practise Manager</p>
                            <p class="social-icons">
                                <a href="#" class="facebook" target="_blank"><i class="ion-social-facebook-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-twitter-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-linkedin-outline"></i></a>
                                <a href="#" target="_blank"><i class="ion-social-googleplus-outline"></i></a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="subtitle text-center wow fadeInDown" data-wow-duration="500ms" data-wow-delay=".3s">Our Support Team</h2>
                        <h3 class="team_name">
                            Administration Staff 
                        </h3>
                        <p class="team_designation">
                            Maria Gildea - Computer Manager <br>
                            Helen Smith - Administration/Computer<br>
                            Diane Hannon - Practice Secretary<br>
                        </p>
                        

                        <h3 class="team_name">
                            Reception Staff 
                        </h3>
                        <p class="team_designation">
                            Debbie Wharton
                            Emma Brown
                            Diane Gillespie
                        </p>

                        <h3 class="team_name">
                            Health Care Support Worker 
                        </h3>
                        <p class="team_designation">
                            Emma Rea
                        </p>
                        <h3 class="team_name"> 
                            Domestic
                        </h3>
                        <p class="team_designation">
                            Barbara Parker
                        </p>
                    </div>
                </div> 

            </div>
        </section>

<!--
            ==================================================
            Portfolio Section Start
            ================================================== -->
            <section id="feature">
                <div class="container">
                    <div class="section-heading">
                        <h1 class="title wow fadeInDown" data-wow-delay=".3s">Facilities</h1>
                        <p class="wow fadeInDown" data-wow-delay=".5s">
                            You must be registered with your GP's online service to access the online services. <br>To find out more about accessing online services please call us on <a href=tel:+44-151-226-1976> +44-151-226-1976 </a>
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-md-4 col-lg-4 col-xs-12">
                            <div class="media wow fadeInUp animated" data-wow-duration="500ms" data-wow-delay="300ms">
                                <div class="media-left">
                                    <div class="icon">
                                        <i class="ion-ios-flask-outline"></i>
                                    </div>
                                </div>
                                <div class="media-body">
                                    <h4 class="media-heading">Online Services</h4>
                                    <li>Online appointment booking
                                    <li>Order or view repeat prescriptions
                                    <li>View your record<br><br>
                                    <a href="https://patient.emisaccess.co.uk/Account/Login" target="_blank">Log in to online services </a><br>
                                    Clicking this link will take you to an external website.

                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-4 col-xs-12">
                            <div class="media wow fadeInDown animated" data-wow-duration="500ms" data-wow-delay="600ms">
                                <div class="media-left">
                                    <div class="icon">
                                        <i class="ion-ios-lightbulb-outline"></i>
                                    </div>
                                </div>
                                <div class="media-body">
                                    <h4 class="media-heading">Parking</h4>
                                    <p>Limited on site car parking is available at the surgery on a first come first served basis</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-4 col-xs-12">
                            <div class="media wow fadeInDown animated" data-wow-duration="500ms" data-wow-delay="900ms">
                                <div class="media-left">
                                    <div class="icon">
                                        <i class="ion-ios-lightbulb-outline"></i>
                                    </div>
                                </div>
                                <div class="media-body">
                                    <h4 class="media-heading">Step free access</h4>
                                    <p>Step free and wheel chair access is available at the surgery.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-4 col-xs-12">
                            <div class="media wow fadeInDown animated" data-wow-duration="500ms" data-wow-delay="1200ms">
                                <div class="media-left">
                                    <div class="icon">
                                        <i class="ion-ios-americanfootball-outline"></i>
                                    </div>
                                </div>
                                <div class="media-body">
                                    <h4 class="media-heading">Disabled WC</h4>
                                    <p>There is one Disabled WC available for patients use  </p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </section> <!-- /#feature -->
                            





        <!--
        ==================================================
        Clients Section Start
        ================================================== -->
        <!-- Commented out logo carousel>
        <section id="clients">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="subtitle text-center wow fadeInDown" data-wow-duration="500ms" data-wow-delay=".3s">Access to Specialist Resources</h2>
                        <h3 class="team_name">Midwife </h3>
                        <p class="team_designation">
                        The Midwives provide a weekly ante-natal clinic and will also provide all necessary care right through pregnancy to birth.<br>
                        Clinic: Thursday 10.00 to 12.00 <br>
                        If you have just found out that you are pregnant, please ring 0151 247 4747 and they will arrange a booking in appointment.<br>
                        </p>

                        <h3 class="team_name">District Nurses</h3>
                        <h3 class="team_name">Macmillan Nurses</h3>
                        <h3 class="team_name">Health Visitor</h3>
                        <p class="team_designation">
                        The health visitor will no longer attend the surgery for baby immunisations.  If you need to speak to your health visitor please contact Norris Green clinic.<br>
                        Health Trainer<br>
                        The health trainer is available every Wednesday morning by appointment only. If any patient would like this service then please speak to a member of staff who can arrange an appointment for you.<br>
                        </p>
                        <h3 class="team_name">Flo Trainer</h3>
                        <p class="team_designation">
                        This clinic is for patients who suffer with high blood pressure.  Joanne holds a surgery every Wednesday morning by appointment only, this service is for patients with a mobile phone.  If your concerned in anyway about your blood pressure, please ask at reception for further details.</p>


                        <div id="clients-logo" class="owl-carousel">
                            <div>
                                <img src="images/clients/logo-1.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-2.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-3.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-4.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-5.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-1.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-2.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-3.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-4.jpg" alt="">
                            </div>
                            <div>
                                <img src="images/clients/logo-5.jpg" alt="">
                            </div>
                        </div>
                        -->
                    </div>
                </div>
            </div>
        </section>
        
        <!-- 
        ================================================== 
            Call To Action Section Start
        ================================================== -->
        <section id="call-to-action">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="block">
                            <h2 class="title wow fadeInDown" data-wow-delay=".3s" data-wow-duration="500ms">INTERESTED IN REGISTERING WITH US?</h1>
                            <p class="wow fadeInDown" data-wow-delay=".5s" data-wow-duration="500ms">Please get in touch with us.</p>
                            <a href="contact.html" class="btn btn-default btn-contact wow fadeInDown" data-wow-delay=".7s" data-wow-duration="500ms">Contact Us</a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>

        <section id="footer">
            <script>
                $("#footer").load("footer.html");
            </script>
        </section> 
        
    </body>
</html>