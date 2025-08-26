<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Complete Responsive Hospital Website Design</title>

        <!--font awesome cdn link-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

        <!--custom css file link-->
        <link rel="stylesheet" href="homepage.css">
    </head>
<body>
<!--header section starts-->
<header class="header">
    <a href="#" class="logo"> <i class="fas fa-heartbeat">hope for life</i> </a>
    <nav class="navbar">
        <a href="#home">home</a>
        <a href="#services">services</a>
        <a href="#about">about</a>
        <a href="#doctors">doctors</a>
        <a href="login.php"><i class='bx bx-log-in'></i>Login</a>
     </nav>

    <div id="menu-btn" class="fas fa-bars"></div>

</header>
<!--header section ends-->

<!--home section starts-->
<section class="home" id="home">
    <div class="image">
        <img src="../images/userimages/image1.png.webp" alt="">
    </div>
    <div class="content">
        <h3>stay safe,stay healthy</h3>
        <p>"Stay safe and stay healthy by taking care of your physical and mental well-being.
             Follow safety guidelines, maintain a balanced diet, exercise regularly, and prioritize rest.
              Remember to stay connected with loved ones and practice good hygiene. 
              A healthy lifestyle keeps you strong and resilient, so take small steps every day to ensure your overall well-being."
        </p>
    </div>
</section>
<!--home section ends-->
  
<!--icons section starts-->
<section class="icons-container">
    <div class="icons">
         <i class="fas fa-user-md"></i>
        <h3>140+</h3>
        <p>doctors at work</p>
    </div>
    <div class="icons">
        <i class="fas fa-users"></i>
         <h3>1040+</h3>
         <p>satisfied patients</p>
    </div>
    <div class="icons">
        <i class="fas fa-procedures"></i>
        <h3>500+</h3>
        <p>bed facility</p>
    </div>
    <div class="icons">
        <i class="fas fa-hospital"></i>
        <h3>80+</h3>
        <p>available hospitals</p>
    </div>
</section>
<!--icons section ends-->

<!-- services section starts-->
<section class="services" id="services">
    <h1 class="heading"> our <span>services</span></h1>

    <div class="box-container">
        <div class="box">
             <i class="fas fa-notes-medical"></i>
             <h3>free checkups</h3>
             <p>"Get a comprehensive health checkup for free! Book your appointment now and stay on top of your health." </p>
        </div>
        <div class="box">
             <i class="fas fa-ambulance"></i>
            <h3>24/7 ambulance</h3>
            <p>"Reach out anytime, day or night—our 24/7 ambulance service is here to provide immediate care." </p>
        </div>
        <div class="box">
            <i class="fas fa-user-md"></i>
            <h3>expert doctors</h3>
            <p>"Trust our experienced doctors for accurate diagnoses and personalized treatment plans."</p>
        </div>
        <div class="box">
            <i class="fas fa-pills"></i>
            <h3>medicines</h3>
            <p>"Get the right medicines prescribed by our expert doctors, available on-site for your convenience."</p>
        </div>
        <div class="box">
            <i class="fas fa-procedures"></i>
            <h3>bed facility</h3>
            <p>"Enjoy a peaceful and healing environment with our well-equipped bed facilities."</p>
        </div>
        <div class="box">
            <i class="fas fa-heartbeat"></i>
            <h3>take care</h3>
            <p>"Remember to take care of yourself, because your well-being matters most."</p>
        </div>
    </div>
</section> 
<!--service section ends-->

<!--about section starts-->
<section class="about" id="about">
    <h1 class="heading"> <span> About </span> us </h1>

    <div class="row">
        <div class="image">
            <img src="../images/userimages/about image.jpg" alt="">
        </div>
        <div class="content">
            <h3>we take care of your healthy life</h3>
            <p>"We take care of you every step of the way. From expert doctors to round-the-clock care, your well-being is our top priority.
                     Our compassionate team ensures you're comfortable and supported throughout your treatment.
                      With state-of-the-art facilities and personalized attention, we focus on your health and recovery.
                       We provide essential medicines and offer the best care, tailored to your needs.
                        Our 24/7 services, including ambulances and bed facilities, are always available for you.
                         Trust us to take care of you with dedication, compassion, and expertise."</p>
        </div>
    </div>
</section>
<!--about section ends-->

<!--doctors section starts-->
<section class="doctors" id="doctors">
    <h1 class="heading"> our <span>doctors</span> </h1>

    <div class="box-container">
        <div class="box">
            <img src="../images/userimages/doctor1.jpg" alt="">
            <h3>Dr.Preethi</h3>
            <span>Dermatologist Expert</span>
        </div>
        <div class="box">
            <img src="../images/userimages/doctor2.jpg" alt="">
            <h3>Dr.John Deo</h3>
            <span>Cardiologist Expert</span>
        </div>
        <div class="box">
            <img src="../images/userimages/doctor3.jpg" alt="">
            <h3>Dr.Prakash</h3>
            <span>Neurologist Expert</span>
        </div>
        <div class="box">
            <img src="../images/userimages/doctor4.jpg" alt="">
            <h3>Dr.Lia</h3>
            <span>Ophthalmologist Expertr</span>
        </div>
    </div>
</section>
<!--doctor section ends-->

<!--footer section starts-->
<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>quick links</h3>
            <a href="#home"> <i class="fas fa-chevron-right"></i> home </a>
            <a href="#services"> <i class="fas fa-chevron-right"></i> services</a>
            <a href="#about"> <i class="fas fa-chevron-right"></i> about </a>
            <a href="#doctors"> <i class="fas fa-chevron-right"></i> doctors </a>
            <a href="#book"> <i class="fas fa-chevron-right"></i> Book</a>
            <a href="Department.html"> <i class="fas fa-chevron-right"></i> Department</a>
        </div>

        <div class="box">
            <h3>our services</h3>
            <a href="#"> <i class="fas fa-chevron-right"></i> dental care </a>
            <a href="#"> <i class="fas fa-chevron-right"></i> massage therapy </a>
            <a href="#"> <i class="fas fa-chevron-right"></i> cardiology </a>
            <a href="#"> <i class="fas fa-chevron-right"></i> diagnosis </a>
            <a href="#"> <i class="fas fa-chevron-right"></i> ambulance services </a>
        </div>

        <div class="box">
            <h3>contact info</h3>
            <a href="#"> <i class="fas fa-phone"></i> +123-456-7890</a>
            <a href="#"> <i class="fas fa-phone"></i> +111-222-3333</a>
            <a href="#"> <i class="fas fa-envelope"></i> abcd@gmail.com </a>
            <a href="#"> <i class="fas fa-envelope"></i> xyza@gmail.com </a>
            <a href="#"> <i class="fas fa-map-marker-alt"></i> banglore, india 560039 </a>
        </div>
        <div class="box">
            <h3>follow us</h3>
            <a href="#"> <i class="fab fa-facebook"></i> facebook</a>
            <a href="#"> <i class="fab fa-twitter"></i> twitter</a>
            <a href="#"> <i class="fab fa-instagram"></i> instagram</a>
            <a href="#"> <i class="fab fa-linkedin"></i> linkedin</a>
            <a href="#"> <i class="fab fa-pinterest"></i> pinterest</a>
        </div>
    </div>
</section>
<!--footer section ends-->

<!-- Modal for module information -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close-button" onclick="closeModal()">&times;</span>
        <h2 id="modal-title"></h2>
        <p id="modal-description"></p>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>