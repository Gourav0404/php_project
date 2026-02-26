<?php include('layout/head.php');?>
<!-- Hero Section Start -->
<section class="hero-video-section" style="margin-top:-90px;">
    <video autoplay muted loop playsinline class="bg-video">
        <source src="assets/video/bssafd.mp4" type="video/mp4">
    </video>
    <!-- Overlay Content -->
    <div class="hero-overlay">
        <h1>Quality Technology Innovation</h1>
        <p>
            Driving Self-reliance in Defence Electronics. Empowering the nation
            with state-of-the-art Radar, Communication, and Electronic Warfare Systems.
        </p>
    </div>
</section>
<style>
    .hero-video-section {
        position: relative;
        height: 100vh;
        overflow: hidden;
    }

    /* Video */
    .bg-video {
        position: absolute;
        top: 50%;
        left: 50%;
        min-width: 100%;
        min-height: 100%;
        transform: translate(-50%, -50%);
        object-fit: cover;
        z-index: 1;
    }

    /* Overlay */
    .hero-video-section::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        /* improves text contrast */
        z-index: 2;
    }

    /* Center Content */
    .hero-overlay {
        position: relative;
        z-index: 3;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 0 15px;
        color: #fff;
    }

    /* Title */
    .hero-overlay h1 {
        font-size: clamp(32px, 4vw, 60px);
        font-weight: 600;
        margin-bottom: 15px;
        letter-spacing: 1px;
        color: white;
    }

    /* Paragraph */
    .hero-overlay p {
        max-width: 800px;
        font-size: clamp(16px, 1.2vw, 20px);
        line-height: 1.7;
        opacity: 0.95;
    }
</style>
<!--<div class="marque-section">-->
<!--    <div class="marquee-wrapper text-slider">-->
<!--        <div class="marquee-inner to-left">-->
<!--            <ul class="marqee-list d-flex">-->
<!--                <li class="marquee-item">-->
<!--                    <span class="text-slider">Business</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">IT Solution</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">Work Process</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">Technology</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">IT Solution</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">Business</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">IT Solution</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">Work Process</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">Technology</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">IT Solution</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">Business</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">IT Solution</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">Work Process</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">Technology</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                    <span class="text-slider">IT Solution</span><span class="text-slider"><img src="assets/img/star.svg" alt="img"></span>-->
<!--                </li>-->
<!--            </ul>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!-- About Section Start -->
<section id="about" class="about-section section-padding fix">
    <div class="container">
        <div class="about-wrapper">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-image-items">
                        <div class="counter-shape float-bob-y">
                            <div class="icon">
                                <img src="assets/img/about/icon-1.svg" alt="icon-img">
                            </div>
                            <div class="content">
                                <h3><span class="count">6,561</span>+</h3>
                            </div>
                        </div>
                        <!--<div class="video-box">-->
                        <!--    <a href="https://bel-india.in/wp-content/uploads/2024/04/WhatsApp-Video-2024-04-20-at-2.15.37-PM.mp4"-->
                        <!--        class="video-buttton video-popup">-->
                        <!--        <i class="fa-solid fa-play"></i>-->
                        <!--        <img src="assets/img/about/circle-text.png" alt="text-img" class="text-circle">-->
                        <!--    </a>-->
                        <!--</div>-->
                        <div class="about-image-1 bg-cover wow fadeInLeft" data-wow-delay=".3s"
                            style="background-image: url('assets/img/about/WhatsApp Image 2026-01-26 at 10.35.30 PM.jpeg');">
                            <div class="about-image-2 wow fadeInUp" data-wow-delay=".5s">
                                <!--<img src="assets/img/about/02.jpg" alt="about-img">-->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <div class="about-content">
                        <div class="section-title">
                            <span class="wow fadeInUp">ABOUT Sampark</span>
                            <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                India’s Trusted Partner in <span>Defence Electronics</span>
                            </h2>
                        </div>
                        <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                            Bharat Electronics Limited (BEL), Ghaziabad is one of the major manufacturing units of BEL under the Ministry of Defence, Government of India. The Ghaziabad unit plays an important role in the design, development, and production of advanced defence electronic systems.
BEL Ghaziabad mainly works in the areas of communication systems, radar-related electronics, electronic warfare components, and strategic defence products for the Indian Armed Forces. The unit is known for its high-quality standards, indigenous technology development, and timely project execution.
BEL Ghaziabad actively supports the Make in India and Atmanirbhar Bharat initiatives by promoting self-reliant defence manufacturing.
                        </p>
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Project Section Start -->
<section id="project" class="project-section-2 section-padding fix">
    <div class="left-shape">
        <img src="assets/img/project/left-shape.png" alt="shape-img">
    </div>
    <div class="right-shape">
        <img src="assets/img/project/right-shape.png" alt="shape-img">
    </div>
    <div class="container">
        <div class="section-title-area">
            <div class="section-title">
                <span class="wow fadeInUp">PROJECTS</span>
                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                    Our Latest Incredible <br> Client's Projects
                </h2>
            </div>
            <div class="array-button wow fadeInUp" data-wow-delay=".5s">
                <button class="array-prev"><i class="fal fa-arrow-right"></i></button>
                <button class="array-next"><i class="fal fa-arrow-left"></i></button>
            </div>
        </div>
        <div class="project-wrapper">
            <div class="swiper project-slider-2">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="project-items style-2">
                            <div class="project-image">
                                <img src="assets/img/project/Remote-Control-Weapon-Station-RCWS-120221210113726335-1200x750-1.jpg" alt="project-img" style="height: 315px;">
                                <div class="project-content">
                                    <!--<p>Tenk & Armoured Fighting Vehicle Electronic System</p>-->
                                    <h4>
                                        <a href="#">Tenk & Armoured Fighting <br> Vehicle Electronic System</a>
                                    </h4>
                                    <a href="#" class="arrow-icon">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="project-items style-2">
                            <div class="project-image">
                                <img src="assets/img/project/naval.jpg" alt="project-img">
                                <div class="project-content">
                                    <!--<p>naval system</p>-->
                                    <h4>
                                        <a href="#">naval system</a>
                                    </h4>
                                    <a href="#" class="arrow-icon">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="project-items style-2">
                            <div class="project-image">
                                <img src="assets/img/project/WhatsApp Image 2026-01-22 at 2.58.02 PM (1).jpeg" alt="project-img">
                                <div class="project-content">
                                    <!--<p>Electro Optics</p>-->
                                    <h4>
                                        <a href="#">Electro Optics</a>
                                    </h4>
                                    <a href="#" class="arrow-icon">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="project-items style-2">
                            <div class="project-image">
                                <img src="assets/img/Web-capture_16-3-2023_212047_.jpeg" alt="project-img">
                                <div class="project-content">
                                    <!--<p>Electro Optics</p>-->
                                    <h4>
                                        <a href="#">Antenna Bel</a>
                                    </h4>
                                    <a href="#" class="arrow-icon">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="project-items style-2">
                            <div class="project-image">
                                <img src="assets/img/ADFCR-ATULYA20221012140812218.jpg" alt="project-img">
                                <div class="project-content">
                                    <!--<p>Electro Optics</p>-->
                                    <h4>
                                        <a href="#">Land Based Radars</a>
                                    </h4>
                                    <a href="#" class="arrow-icon">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="project-items style-2">
                            <div class="project-image">
                                <img src="assets/img/WhatsApp Image 2026-01-27 at 2.19.00 PM.jpeg" alt="project-img">
                                <div class="project-content">
                                    <!--<p>Electro Optics</p>-->
                                    <h4>
                                        <a href="#">Network Centric System (NCS)</a>
                                    </h4>
                                    <a href="#" class="arrow-icon">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="project-items style-2">
                            <div class="project-image">
                                <img src="assets/img/Gq5Ff1jWIAE47W9.jpg" alt="project-img">
                                <div class="project-content">
                                    <!--<p>Electro Optics</p>-->
                                    <h4>
                                        <a href="#">Akashteer</a>
                                    </h4>
                                    <a href="#" class="arrow-icon">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--<< Team Section Start >>-->
<section class="team-section-3 fix pt-0 section-padding mt-4">
    <div class="container mt-4">
        <div class="section-title-area">
            <div class="section-title">
                <!--<span class="wow fadeInUp">Team Members</span>-->
                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                    A team of experienced General Managers <br> driving strategy and growth.
                </h2>
            </div>
            <!-- <a href="team.html" class="theme-btn wow fadeInUp" data-wow-delay=".5s">
                All Member <i class="fa-solid fa-arrow-right-long"></i>
            </a> -->
        </div>
        <!-- Swiper -->
        <div class="swiper team-slider">
            <div class="swiper-wrapper">
                <!-- Team Item -->
                <div class="swiper-slide">
                    <div class="single-team-items">
                        <div class="team-image">
                            <img src="assets/img/team/ant.png" alt="team-img">
                        </div>
                        <div class="team-content text-center">
                            <h3><a href="#">Incharge GM (ANTENNA)</a></h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti, dolorem.
                                Assumenda laborum doloribus laudantium velit saepe aliquam repudiandae maiores
                                optio magni accusamus porro, libero consectetur distinctio qui aliquid et cumque.
                                <br><br><span style="float: right;">-PRAKASH RAO V</span>
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Repeat slides -->
                <div class="swiper-slide">
                    <div class="single-team-items">
                        <div class="team-image">
                            <img src="assets/img/team/dccs.png" alt="team-img">
                            
                        </div>
                        <div class="team-content text-center">
                            <h3><a href="#">GM (DCCS)</a></h3>
                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ex similique
                                dolorem laborum ipsa quia voluptatum sit mollitia esse, distinctio eum impedit
                                adipisci aut, quae quas fuga fugit rem veniam. Laborum.
                                <br><br><span style="float: right;">-Jitendra Singh</span>
                            </p>

                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="single-team-items">
                        <div class="team-image">
                            <img src="assets/img/team/rashmi_k.png" alt="team-img">
                           
                        </div>
                        <div class="team-content text-center">
                            <h3><a href="#">GM (SCCS) and Unit Head</a></h3>
                            <p>Hindi is our mother tongue. We prefer Hindi in our day-to-day communication.
                                So, it is commendable to have BEL Ghaziabad’s website in Hindi as well. It will
                                be convenient for all.<br><br><span style="float: right;">-Rashmi Kathuria</span></p>

                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="single-team-items">
                        <div class="team-image">
                            <img src="assets/img/team/ncs.png" alt="team-img">
                          
                        </div>
                        <div class="team-content text-center">
                            <h3><a href="#">GM (NCS)</a></h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent
                                libero.
                                Sed cursus ante dapibus diam.<br><br><span style="float: right;">-Sameer</span></p>

                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="single-team-items">
                        <div class="team-image">
                            <img src="assets/img/team/radar.png" alt="team-img">
                           
                        </div>
                        <div class="team-content text-center">
                            <h3><a href="#">GM (RADAR)</a></h3>
                            <p>Bel-Sampark is one of the most important portals used by everyone for their daily work .
                                It is very delightful that IS Department has bilingualized Bel-Sampark portal. This will
                                provide convenience to everyone and will further strengthen the status of the Official
                                Language
                                in the unit.<br><br><span style="float: right;">-Dheeraj Talwar</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Dots -->
        <div class="swiper-dot-2">
            <div class="dot-2 team-pagination"></div>
        </div>
    </div>
</section>


<style>
.single-team-items .team-content {
  clip-path: polygon(100% 0, 100% 100%, 0 100%, 0 0%) !important;
}
    .gallery-section {
        padding: 60px 50px;
        background: #f4f6f8;
    }

    .gallery-section h2 {
        text-align: center;
        font-size: 32px;
        margin-bottom: 40px;
        color: #222;
    }

    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        /* 3 photos per row */
        gap: 25px;
    }

    .gallery-item {
        overflow: hidden;
        border-radius: 14px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .gallery-item img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-item:hover img {
        transform: scale(1.12);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .photo-gallery {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .photo-gallery {
            grid-template-columns: 1fr;
        }
    }
</style>


<section class="gallery-section">
    <h2>Electronics Gallery</h2>

    <div class="photo-gallery">
        <div class="gallery-item">
            <img src="assets/img/project/Remote-Control-Weapon-Station-RCWS-120221210113726335-1200x750-1.jpg" alt="Laptop">
        </div>
        <div class="gallery-item">
            <img src="assets/img/project/naval.jpg" alt="Smartphone">
        </div>
        <div class="gallery-item">
            <img src="assets/img/project/WhatsApp Image 2026-01-22 at 2.58.02 PM (1).jpeg" alt="Headphones">
        </div>

        <div class="gallery-item">
            <img src="assets/img/project.jpeg" alt="Keyboard">
        </div>
        <div class="gallery-item">
            <img src="assets/img/project2.jpeg" alt="Smartwatch">
        </div>
        <div class="gallery-item">
            <img src="assets/img/project1.jpeg" alt="Camera">
        </div>
        <div class="gallery-item">
            <img src="assets/img/project4.jpeg" alt="Keyboard">
        </div>
        <div class="gallery-item">
            <img src="assets/img/Gq5Ff1jWIAE47W9.jpg" alt="Smartwatch">
        </div>
        <div class="gallery-item">
            <img src="assets/img/WhatsApp Image 2026-01-27 at 2.19.00 PM.jpeg" alt="Camera">
        </div>
    </div>
</section>

<!--<< Cta Section Start >>-->
<section class="cta-section">
    <div class="container">
        <div class="cta-wrapper">
            <div class="mask-shape">
                <img src="assets/img/cta-mask.png" alt="shape-img">
            </div>
            <div class="circle-shape">
                <img src="assets/img/circle.png" alt="shape-img">
            </div>
            <div class="cta-image wow fadeInUp" data-wow-delay=".3s">
                <img src="assets/img/cta.png" alt="cta-img">
            </div>
            <div class="cta-items">
                <h3 class="wow fadeInUp" data-wow-delay=".5s">Stay Connected With <br> BEL Sampark</h3>
                <!--<a href="#contact-us" class="theme-btn bg-white wow fadeInUp" data-wow-delay=".7s">-->
                <!--    get A Quote-->
                <!--    <i class="fa-solid fa-arrow-right-long"></i>-->
                <!--</a>-->
            </div>
        </div>
    </div>
</section>

<!-- footer -->

<?php include('layout/footer.php');?>