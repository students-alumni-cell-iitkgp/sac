<?php
/*
OLD SAC HOMEPAGE IMPLEMENTATION – PRESERVED
==========================================================================
The original index.php markup is preserved verbatim below inside this PHP
block comment so that legacy includes (navbar.php, footer.php, preloader.php)
do not execute and zero bytes are sent to the browser.
Note: one inner CSS comment closer (original line 42) was spaced out as
'* /' to keep this PHP block comment valid. To restore the old homepage,
remove the new implementation below, uncomment this block, and remove the
space in that '* /' closer.
==========================================================================

<!DOCTYPE html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="..\img\favicon_io\Logo2.2.ico" type="image/x-icon" />
    <title>Students' Alumni Cell</title>


    <!-- CSS only -->
    <!-- Bootstrap 4.5.2 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <script defer src="https://use.fontawesome.com/releases/v5.0.7/js/all.js"></script>

    <!-- Pathway Font -->
    <link href="https://fonts.googleapis.com/css?family=Pathway+Gothic+One|Source+Sans+Pro:400" rel="stylesheet">

    <!-- Bootstrap 4 Stylesheet -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <!-- jquery -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
    </script>
    <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.js"
        integrity="sha256-cVd/tGoi+gMVBrq5xd20ZA447xChtJWaESiLQc5LB1c=" crossorigin="anonymous"></script> -->
    <link rel="stylesheet" type="text/css" href="css/homepagenew.css">
    <link rel="stylesheet" type="text/css" href="css/homepage1new.css">

    <style>
        .btn-outline-primary:hover,
        .btn-outline-primary:active,
        .btn-outline-primary:visited {
            background-color: #00416d !important;
            border-color: #00416d !important;
            color: white !important;
        }

        .btn-outline-primary {
            color: #00416d !important;
            border-color: white !important;
        }

        .hero-carousel .carousel-item .carousel-image {
            /* background-size: 100% 100%; * /
        }

        .carousel-control-nexti,
        .carousel-control-previ {
            background-color: none;
            width: fit-content;
            height: fit-content;
            font-size: 2rem;
            color: rgba(0, 0, 0, 0.74);
            position: absolute;
            top: 0;
            left: 2%;
            opacity: 0.6;

        }

        .carousel-control-nexti {
            left: auto;
            right: 2%;
        }

        .carousel-control-nexti:hover,
        .carousel-control-previ:hover {
            color: black;
            transition: ease-in-out;
        }

        @media only screen and (max-width:500px) {
            .hero-carousel .carousel-item {
                height: 350px;
            }

            .hero-carousel .carousel-item .carousel-image {
                height: 350px;
            }

        }
    </style>
    <script>
        function resizeframe(obj) {
            obj.style.height = obj.contentWindow.document.body.scrollHeight + "px";
        }
    </script>

</head>


<body>
    <?php include 'navbar.php' ?>
    <div id="carouselExampleIndicators" style="width:100%; height:100%" class="carousel slide hero-carousel" data-ride="carousel">
        <ol class="carousel-indicators">
            <!--<li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
             <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="4"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="5"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="6"></li>-->
        </ol>
        <div class="carousel-container"><img src="./img/aam22/webcoverOld.jpg" alt="Alumni Meet Banner" style="width:100vw; height:40vh"></div>
        <!-- <div class="carousel-inner" style="width:100vw; height:40vh">
            <div class="carousel-item active">
                <div class="carousel-image" style="background-image:url('./img/aam22/webcoverOld.jpg');background-size:100% 50%"></div> -->

                <!--</div>
             <div class="carousel-item" style>
                <div class="carousel-image" style="background-image:url('img/indexslider/phonathon2019.webp');"></div>
            </div>
            <div class="carousel-item">
                <div class="carousel-image" style="background-image:url('img/indexslider/alvida.webp');" ></div>
            </div>
            <div class="carousel-item">
                <div class="carousel-image" style="background-image:url('img/indexslider/convocation.webp');"></div>
            </div>
            <div class="carousel-item">
                <div class="carousel-image" style="background-image:url('img/indexslider/imprint.webp');"></div>
            </div>
             <div class="carousel-item"> 
            <div class="carousel-image" style="background-image:url('img/indexslider/sac-logo.webp');"></div>
            </div> 
            <div class="carousel-item">
                <div class="carousel-image" style="background-image:url('img/indexslider/homecoming.webp')"></div>
            </div> -->
            <!-- </div> -->
            <!-- <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a> -->
        <!-- </div> -->
    </div>
    <main>
        <section class="section-1 justify-content-center" style="display:flex;overflow:hidden">
            <div class="container" style="margin:18px">
                <div class="row">
                    <div class="col-md-9 col-12">
                        <div class="panel text-left">
                            <h1>ABOUT US</h1>
                            <div class="progress" style="height: 0.4rem;">
                                <div id="one" class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="height:0.4rem;">
                                </div>
                            </div>
                            <p class="pt-4" style="opacity: 1" align="justify">
                                The Students' Alumni Cell, IIT Kharagpur is a voluntary student body working under the
                                aegis of the Dean, Alumni Affairs. It strives to bridge
                                the gap between IIT Kharagpur and its esteemed alumni community.

                                The Students' Alumni Cell continuously endeavours to strengthen the relations of the
                                alumni of this Institute and their alma mater. It has been instrumental in organising
                                the Annual Alumni Meet, Regional Student Alumni Meet, regular guest lectures by
                                distinguished alumni in the campus, publishing the annual literary magazine (Yearnings
                                of Yore) & the annual yearbook. The Students' Alumni Cell also operates the Student -
                                Alumni Mentorship Programme, My Imprint (Giving Back - Alumni contribution) and
                                organises Alvida (the annual farewell dinner).

                            </p>
                        </div>
                    </div>
                    <br>
                    <div id="x" class="col-md-3 col-12" style="position:relative">
                        <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fiitkgp.alumnicell&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" style="border:none;position:absolute;top:0;right:0;left:0;bottom:0;height:100% !important;width:100% !important" scrolling="no" onload="resizeframe(this)" frameborder="0" allowTransparency="true" allow="encrypted-media">
                        </iframe>
                    </div>
                </div>
            </div>
        </section>


    </main>

    <section id="timeline">

        <div class="tl-item">

            <div class="tl-bg" style="background-image: url(img/marathon1.webp)"></div>

            <div class="tl-year">
                <p class="f2"><u>What We Do</u></p>
                <br>
                <p class="f2 heading --sanSerif">For Alumni</p>
            </div>

            <div class="tl-content">
                <h1></h1>
                <p>The Cell helps the alumni in staying connected to their alma mater. Through regular interactions with
                    the students, the alumni get a chance to share their experiences and impart the knowledge they have
                    acquired to the next generation of KGPians. Also, with this interchange, they get a glimpse of the
                    young minds of the nation.</p>
            </div>

        </div>

        <div class="tl-item">

            <div class="tl-bg" style="background-image: url(img/IIT.webp)"></div>

            <div class="tl-year">
                <p class="f2"><u>What We Do</u></p>
                <br>
                <p class="f2 heading--sanSerif">For Institute</p>
            </div>

            <div class="tl-content">
                <h1 class="f3 text--accent ttu"></h1>
                <p>Students' Alumni Cell reconnects the Institute and alumni, providing the alumni with an avenue to
                    give back to their alma mater. The Institution Development Programme (IDP) aims to promote the
                    Institute's domestic ranking while simultaneously improving the international stature.</p>
            </div>

        </div>

        <div class="tl-item">

            <div class="tl-bg" style="background-image: url(img/imprint.webp)"></div>

            <div class="tl-year">
                <p class="f3 text --accent ttu"><u>What We Do</u></p>
                <br>
                <p class="f2 heading--sanSerif">For Students</p>
            </div>

            <div class="tl-content">
                <h1 class="f3 text--accent ttu"></h1>
                <p>Students' Alumni Cell works in conjunction with the student administration bodies and is therefore
                    constantly in touch with the needs and wants of the students. It connects the students with the
                    alumni, giving them a chance to interact with some of the most eminent personalities in all fields
                    of work. It works towards making their learning experience more holistic.</p>
            </div>

        </div>

    </section>

    <section class="section-3">
        <div class="container-fluid">
            <h1 class="text-center" style="font-family: 'Raleway', sans-serif">News & Updates</h1>
        </div>
    </section>
    <br>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div id="inam" class="carousel slide" data-ride="carousel" data-interval="false">
                    <div class="carousel-inner">
                        <!--New Update added dated 10/04/22-->
                        <div class="carousel-item active">
                            <div class="container">
                                <div class="row">
                                    <!-- <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/y1.webp" style="height: 300px;"
                                                class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">We aim to democratise access to overseas education for 10 million global citizens</h5>
                                                <p class="card-text">To empower students across the spectrum by making quality global education accessible for all, built a customer-focused online platform that offers end-to-end services for students.... <br><br><button type="button" class="btn btn-outline-primary"><a
                                                            href="https://yourstory.com/2022/04/democratising-overseas-education-access-10-million-global-citizens/amp"
                                                            target="_blank"
                                                            style="color:white">More...</a></button>
                                                </p>
                                            </div>
                                        </div>
                                    </div> -->
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/atal.png" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">The Yogic Avabodha – Atal</h5>
                                                <p class="card-text">The spirit of a warrior, the body of iron and a heart of gold, yes we are talking about an explorer of life, Mr. Atal Agarwal, an alumnus of IIT Kharagpur, who graduated in 2017 and became one among the few IITians who represented Indian Institute of Technology (IIT) as an Alum in the prestigious title of Ironman athlete competition.....<br><br><button type="button" class="btn btn-outline-primary"><a href="https://kgpchronicle.iitkgp.ac.in/the-yogic-avabodha-atal/" target="_blank" style="color:white">More...</a></button></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/boult-affinity-final.jpg" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">Affinity Programme 2022: Enjoy exciting offers on all Boult Audio Products.</h5>
                                                <p class="card-text">We are thrilled to collaborate with Boult Audio, a global leader in the audio equipment market, under our Affinity Programme. Enjoy exclusive offers like flat 15% off, extended warranty and other special benefits. Use your Institute email id and coupon code: IITKGP15BA.
                                                    <br><br><button type="button" class="btn btn-outline-primary">
                                                        <a href="affinity.php" style="color:white">More...</a></button>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="pic1.jpg" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">Not satisfied with DRDO performance, govt appoints Samir Kamat as new DRDO chief</h5>
                                                <p class="card-text">According to an order by the Appointments Committee of Cabinet, “Appointment of Samir V. Kamat, Distinguished Scientist and Director General, Naval Systems & Materials as Secretary, Department of Defence Research and Development and Chairman, DRDO.....<br><br><button type="button" class="btn btn-outline-primary"><a href="https://www.indiatoday.in/india/story/govt-appoints-samir-kamat-as-new-drdo-chief-1992625-2022-08-26" target="_blank" style="color:white">More...</a></button></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="pic2.jpg" style="height: 300px;"
                                                class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">Forbes 30 Under 30 – Alumnus Prof. Srijan Kumar</h5>
                                                <p class="card-text">Prof. Kumar is an Assistant Professor at the Georgia Institute of Technology. He is a specialist in
                                                AI, ML, and Data Science. In his attempt to make the internet a safer place he is involved in
                                                developing Data Science and Machine Learning .....<br><br><button type="button" class="btn btn-outline-primary"><a
                                                            href="https://kgpchronicle.iitkgp.ac.in/forbes-30-under-30-alumnus-prof-srijan-kumar/"
                                                            target="_blank"
                                                            style="color:white">More...</a></button>
                                                </p>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                        <!--New Update added eneded dated 10/04/22-->
                        <div class="carousel-item">
                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/07.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">COVID-19: IIT Kharagpur Alumni Foundation starts fundraiser for 20 ICU beds</h5>
                                                <p class="card-text">With an aim of improving the hospital infrastructure and helping Kharagpur to fight against the COVID wave, the IIT Kharagpur has started a fundraiser to supply beds to the institute’s new hospital with with 20 ICU beds and 80 ward beds..... <br><br><button type="button" class="btn btn-outline-primary"><a href="https://news.careers360.com/covid-19-iit-kharagpur-alumni-foundation-starts-fundraiser-for-20-icu-beds" target="_blank" style="color:white">More...</a></button>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/08.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">IITians Spearheading The AI Revolution In India</h5>
                                                <p class="card-text"> The IITians are making a mark in the domain of artificial intelligence. we are celebrating 20 IIT alumni currently leading AI in India. While some hold key positions in tech companies, others have chosen the entrepreneurial journey.....<br><br><button type="button" class="btn btn-outline-primary"><a href="https://analyticsindiamag.com/iitians-spearheading-the-ai-revolution-in-india/" target="_blank" style="color:white">More...</a></button>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/09.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">IIT Kharagpur Alumnus Mix Board Games With Augmented Reality</h5>
                                                <p class="card-text">PlayShifu, an Augmented Reality (AR) toymaker founded by IIT Kharagpur alumnus Vivek Goyal and Dinesh Advani, has its presence in over 35 countries and a customer base of over 7 lakh.....<br><br><button type="button" class="btn btn-outline-primary"><a href="https://www.thebetterindia.com/259139/playshifu-artificial-reality-stem-game-toymaker-made-in-india/" target="_blank" style="color:white">More...</a></button></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/01.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">IIT-KGP Alumni hold online quiz to raise funds for campus workers</h5>
                                                <p class="card-text">With the pandemic and lockdown raising question mark over the next semester, students and alumni got together to help alleviate the distress of informal workers on campus... <br><br><button type="button" class="btn btn-outline-primary"><a href="https://indianexpress.com/article/cities/kolkata/rs-90-lakh-and-50-yrs-iit-kgp-alumni-hold-online-quiz-to-raise-funds-for-campus-workers-6480765/" target="_blank" style="color:white">More...</a></button>
                                                </p>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/05.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">Coronavirus: Startups by IIT-KGP alumni unveil tech to fight pandemic</h5>
                                                <p class="card-text">IIT Kharagpur alumnus Debayan Saha has collaboratively developed Airlens Minus Corona, a device which may help sanitise large areas...<br><br><button type="button" class="btn btn-outline-primary"><a href="https://economictimes.indiatimes.com/small-biz/startups/newsbuzz/coronavirus-start-ups-by-iit-kgp-alumni-unveil-tech-to-fight-pandemic/articleshow/75179928.cms" target="_blank" style="color:white">More...</a></button>
                                                </p>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/03.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">IIT Alumnus Launches Mission 10k Khushiyan; 10,000 Children To Receive Educational Play Boxes</h5>
                                                <p class="card-text">As part of this campaign -- Mission 10K Khushiyaan, Anthill Creations seeks to deliver 10,000 underprivileged children with educational boxes. The educational boxes will provide the children an opportunity to learn via structured games...<br><br><button type="button" class="btn btn-outline-primary"><a href="https://www.ndtv.com/education/iit-alumnus-launches-mission-10k-khushiyan-10000-children-receive-educational-play-boxes" target="_blank" style="color:white">More...</a></button></p>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                        </div>
                        <div class="carousel-item">
                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/06.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">How an IIT Kharagpur alumnus, investment banker, and traveller started a trekking company</h5>
                                                <p class="card-text">Trekmunk is a Delhi-NCR based bootstrapped startup. Apart from regular treks, it hosts trail cleaning treks and escorts doctors to high altitudes to treat the less fortunate...<br><br><button type="button" class="btn btn-outline-primary"><a href="https://yourstory.com/2020/09/iit-kharagpur-alumnus-investment-banker-traveller-trekking-startup" target="_blank" style="color:white">More...</a></button></p>

                                            </div>

                                        </div>

                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/02.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">IIT & Super30 alumni launch Uber-like study help app FILO for K12 students</h5>
                                                <p class="card-text">FILO is a sachet education app that aims to bridge the foundational divide for millions of deserving students of India with a lifeline - a simple video call that connects students with expert teachers...<br><br><button type="button" class="btn btn-outline-primary"><a href="https://www.livemint.com/brand-post/iit-super30-alumni-launch-uber-like-study-help-app-filo-for-k12-students-11606311047505.html" target="_blank" style="color:white">More...</a></button></p>

                                            </div>

                                        </div>

                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/04.webp" style="height: 300px;" class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">Lockdown: IIT Kharagpur alumni to provide financial aid to 10,500 unorganised sector workers</h5>
                                                <p class="card-text">The beneficiaries, who will receive financial assistance for six months, include daily wagers in eateries, ward boys of the hostels, laundrymen, tea stall owners, rickshaw-pullers, domestic workers and labourers engaged in construction projects, it said...<br><br><button type="button" class="btn btn-outline-primary"><a href="https://www.hindustantimes.com/education/lockdown-iit-kharagpur-alumni-to-provide-financial-aid-to-10-500-unorganised-sector-workers/story-QBr2qCFZQ84qWgAaBM93rN.html" target="_blank" style="color:white">More...</a></button></p>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                        </div>

                        <div class="carousel-item">
                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/Alumina.jpg" style="height: 300px;"
                                                class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">IIT Kharagpur develops cutting-edge technology to reduce Red Mud by Alumina refining</h5>
                                                <p class="card-text">IIT Kharagpur and Vedanta Aluminium have developed a process to significantly reduce the generation of bauxite residue, commonly known as red mud, in the alumina refining process. The patented process...<br><br><button type="button" class="btn btn-outline-primary"><a
                                                            href="https://kgpchronicle.iitkgp.ac.in/iit-kharagpur-develops-cutting-edge-technology-to-reduce-red-mud-by-alumina-refining/"
                                                            target="_blank"
                                                            style="color:white">More...</a></button></p>

                                            </div>

                                        </div>

                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/grp_photo.jpg" style="height: 300px;"
                                                class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">'Our classes were held where freedom fighters were locked up,' says Narasimhan Venkatesan Patel, Alumnus of the First Batch at IIT KGP</h5>
                                                <p class="card-text">Mr. Narasimhan Venkatesan Patel, Former Member of the Railway Board and an Electrical Engineering Alumnus (1951-55) of IIT Kharagpur, shares some interesting anecdotes about the faculty...<br><br><button type="button" class="btn btn-outline-primary"><a
                                                            href="https://kgpchronicle.iitkgp.ac.in/our-classes-were-held-where-freedom-fighters-were-locked-up-says-narasimhan-venkatesan-patel-alumnus-of-the-first-batch-at-iit-kgp/"
                                                            target="_blank"
                                                            style="color:white">More...</a></button></p>

                                            </div>

                                        </div>

                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="card" style="height: 100% !important;">
                                            <img src="img/news&updates/mou.jpg" style="height: 300px;"
                                                class="card-img-top">
                                            <div class="card-body">
                                                <h5 class="card-title">IIT Kharagpur Signs MoU with Uneverse Mobilty, a Kolkata based Startup, for the Development & Commercialization of Sodium Ion Batteries in India</h5>
                                                <p class="card-text">Indian Institute of Technology Kharagpur signed a Memorandum of Understanding (MoU) with Uneverse Mobility Pvt Ltd, a Kolkata based startup focusing on next generation battery technology...<br><br><button
                                                        type="button" class="btn btn-outline-primary"><a
                                                            href="https://kgpchronicle.iitkgp.ac.in/iit-kharagpur-signs-mou-with-uneverse-mobilty-a-kolkata-based-startup-for-the-development-commercialization-of-sodium-ion-batteries-in-india/"
                                                            target="_blank"
                                                            style="color:white">More...</a></button></p>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                        </div>

                    </div>
                    <span class="carousel-control-previ fas fa-chevron-circle-left fa-2x" data-target="#inam" data-slide="prev"></span>
                    <span class="carousel-control-nexti fas fa-chevron-circle-right fa-2x" data-target="#inam" data-slide="next"></span>

                </div>

            </div>

        </div>

    </div>

    <br><br>

    <?php include 'footer.php' ?>
    <!-- <?php include 'preloader.php' ?> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $("#one").each(function() {
            $(this).addClass("progress-bar-purple");
        });
        (function($) {
            "use strict";

            // manual carousel controls
            $('.next').click(function() {
                $('.carousel').carousel('next');
                return false;
            });
            $('.prev').click(function() {
                $('.carousel').carousel('prev');
                return false;
            });

        })(jQuery);

        (function($) {

            $(document).ready(function() {
                // Pause hero carousel
                $('.hero-carousel').carousel('pause');
            });

        })(jQuery);
    </script>

</body>
*/
?>
<!-- OLD SAC HOMEPAGE IMPLEMENTATION – PRESERVED (commented out in PHP block above) -->

<!-- NEW SAC HOMEPAGE IMPLEMENTATION -->
<?php
/* ==========================================================================
   SAC IIT Kharagpur — Homepage Data & Helpers
   Uses unified navbar.php so all pages share ONE consistent navbar with
   dynamic active-page highlighting and zero unwanted transition movement.
   ========================================================================== */

$sac_announcements = [
    [
        'label' => '23rd Annual Alumni Meet Registration',
        'badge' => 'Open',
        'href' => 'https://alumni.iitkgp.ac.in',
        'external' => true,
    ],
    [
        'label' => 'Share Your Story With SAC',
        'badge' => '',
        'href' => '#share-your-story',
        'external' => false,
    ],
    [
        'label' => 'ACAP Registration — Alumni Career Assistance',
        'badge' => 'Soon',
        'href' => 'acap_registration.php',
        'external' => false,
    ],
];

$sac_events = [
    [
        'image' => 'img/day1c/compressed day 1/alumni.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'Alumni gathered on campus during the 23rd Annual Alumni Meet',
        'category' => '23rd Annual Alumni Meet',
        'title' => '23rd Annual Alumni Meet',
        'date' => 'Date to be announced',
        'venue' => 'IIT Kharagpur Campus',
        'description' => 'Official dates, programme details, and registration information for the 23rd Annual Alumni Meet will be shared by SAC when available.',
        'status' => 'Coming Soon',
        'href' => 'aam22.php',
        'link_label' => 'Explore Event',
    ],
    [
        'image' => 'img/alumnitalks-2019-2.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'Distinguished alumnus speaking during the Alumni Talk Series at IIT Kharagpur',
        'category' => 'Student Interaction',
        'title' => 'Alumni Talk Series',
        'date' => 'Schedule to be announced',
        'venue' => 'IIT Kharagpur Campus',
        'description' => 'Watch this space for official speaker, schedule, venue, and participation updates from SAC.',
        'status' => 'Coming Soon',
        'href' => 'alumni_talks.php',
        'link_label' => 'Explore Event',
    ],
    [
        'image' => 'img/homecoming2022/hc0.webp',
        'img_class' => 'sac-card-img--center',
        'alt' => 'Alumni and families gathered in front of IIT Kharagpur Main Building during Homecoming',
        'category' => 'Homecoming',
        'title' => 'Homecoming',
        'date' => 'Date to be announced',
        'venue' => 'IIT Kharagpur Campus',
        'description' => 'Official dates, programme details, and registration information will be shared by SAC when available.',
        'status' => 'Coming Soon',
        'href' => 'homecoming2022.php',
        'link_label' => 'Explore Event',
    ],
    [
        'image' => 'img/Alvida/Alvida_2025/Alvida01.webp',
        'img_class' => 'sac-card-img--center',
        'alt' => 'Graduating students gathered in the auditorium during Alvida 2025',
        'category' => 'Annual Farewell',
        'title' => 'Alvida',
        'date' => 'Date to be announced',
        'venue' => 'IIT Kharagpur Campus',
        'description' => 'The annual farewell dinner celebrating graduating batches as they join the global IIT Kharagpur alumni community.',
        'status' => 'Coming Soon',
        'href' => 'alvida.php',
        'link_label' => 'Explore Event',
    ],
];

$sac_audiences = [
    [
        'label' => 'ALUMNI',
        'icon' => 'users',
        'heading' => 'For Alumni',
        'body' => 'Stay connected with IIT Kharagpur, reconnect with fellow alumni, share experiences, and contribute to the Institute community.',
    ],
    [
        'label' => 'STUDENTS',
        'icon' => 'heart',
        'heading' => 'For Students',
        'body' => 'Learn from alumni experiences, receive career guidance and mentorship, explore opportunities, and build meaningful professional connections.',
    ],
    [
        'label' => 'INSTITUTE',
        'icon' => 'network',
        'heading' => 'For the Institute',
        'body' => 'Strengthen alumni relationships, encourage alumni participation, and build a lasting, supportive IIT Kharagpur community.',
    ],
];

$sac_stories = [
    [
        'image' => 'img/atal.png',
        'img_class' => 'sac-card-img--top',
        'alt' => 'The Yogic Avabodha – Atal',
        'category' => 'Alumni Achievement',
        'title' => 'The Yogic Avabodha – Atal',
        'summary' => 'The spirit of a warrior, the body of iron and a heart of gold, yes we are talking about an explorer of life, Mr. Atal Agarwal, an alumnus of IIT Kharagpur, who graduated in 2017 and became...',
        'href' => 'https://kgpchronicle.iitkgp.ac.in/the-yogic-avabodha-atal/',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/boult-affinity-final.jpg',
        'img_class' => 'sac-card-img--top',
        'alt' => 'Affinity Programme 2022: Enjoy exciting offers on all Boult Audio Products.',
        'category' => 'Affinity Programme',
        'title' => 'Affinity Programme 2022: Enjoy exciting offers on all Boult Audio Products.',
        'summary' => 'We are thrilled to collaborate with Boult Audio, a global leader in the audio equipment market, under our Affinity Programme. Enjoy exclusive offers like flat 15% off, extended warranty and...',
        'href' => 'affinity.php',
        'external' => false,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'pic1.jpg',
        'img_class' => 'sac-card-img--top',
        'alt' => 'Not satisfied with DRDO performance, govt appoints Samir Kamat as new DRDO chief',
        'category' => 'Alumni Achievement',
        'title' => 'Not satisfied with DRDO performance, govt appoints Samir Kamat as new DRDO chief',
        'summary' => 'According to an order by the Appointments Committee of Cabinet, “Appointment of Samir V. Kamat, Distinguished Scientist and Director General, Naval Systems & Materials as Secretary...',
        'href' => 'https://www.indiatoday.in/india/story/govt-appoints-samir-kamat-as-new-drdo-chief-1992625-2022-08-26',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/07.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'COVID-19: IIT Kharagpur Alumni Foundation starts fundraiser for 20 ICU beds',
        'category' => 'Community Impact',
        'title' => 'COVID-19: IIT Kharagpur Alumni Foundation starts fundraiser for 20 ICU beds',
        'summary' => 'With an aim of improving the hospital infrastructure and helping Kharagpur to fight against the COVID wave, the IIT Kharagpur has started a fundraiser to supply beds to the institute’s new...',
        'href' => 'https://news.careers360.com/covid-19-iit-kharagpur-alumni-foundation-starts-fundraiser-for-20-icu-beds',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/08.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'IITians Spearheading The AI Revolution In India',
        'category' => 'Alumni News',
        'title' => 'IITians Spearheading The AI Revolution In India',
        'summary' => 'The IITians are making a mark in the domain of artificial intelligence. we are celebrating 20 IIT alumni currently leading AI in India. While some hold key positions in tech companies, others...',
        'href' => 'https://analyticsindiamag.com/iitians-spearheading-the-ai-revolution-in-india/',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/09.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'IIT Kharagpur Alumnus Mix Board Games With Augmented Reality',
        'category' => 'Alumni Achievement',
        'title' => 'IIT Kharagpur Alumnus Mix Board Games With Augmented Reality',
        'summary' => 'PlayShifu, an Augmented Reality (AR) toymaker founded by IIT Kharagpur alumnus Vivek Goyal and Dinesh Advani, has its presence in over 35 countries and a customer base of over 7 lakh.....',
        'href' => 'https://www.thebetterindia.com/259139/playshifu-artificial-reality-stem-game-toymaker-made-in-india/',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/01.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'IIT-KGP Alumni hold online quiz to raise funds for campus workers',
        'category' => 'Community Impact',
        'title' => 'IIT-KGP Alumni hold online quiz to raise funds for campus workers',
        'summary' => 'With the pandemic and lockdown raising question mark over the next semester, students and alumni got together to help alleviate the distress of informal workers on campus...',
        'href' => 'https://indianexpress.com/article/cities/kolkata/rs-90-lakh-and-50-yrs-iit-kgp-alumni-hold-online-quiz-to-raise-funds-for-campus-workers-6480765/',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/05.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'Coronavirus: Startups by IIT-KGP alumni unveil tech to fight pandemic',
        'category' => 'Alumni Achievement',
        'title' => 'Coronavirus: Startups by IIT-KGP alumni unveil tech to fight pandemic',
        'summary' => 'IIT Kharagpur alumnus Debayan Saha has collaboratively developed Airlens Minus Corona, a device which may help sanitise large areas...',
        'href' => 'https://economictimes.indiatimes.com/small-biz/startups/newsbuzz/coronavirus-start-ups-by-iit-kgp-alumni-unveil-tech-to-fight-pandemic/articleshow/75179928.cms',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/03.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'IIT Alumnus Launches Mission 10k Khushiyan; 10,000 Children To Receive Educational Play Boxes',
        'category' => 'Alumni Achievement',
        'title' => 'IIT Alumnus Launches Mission 10k Khushiyan; 10,000 Children To Receive Educational Play Boxes',
        'summary' => 'As part of this campaign -- Mission 10K Khushiyaan, Anthill Creations seeks to deliver 10,000 underprivileged children with educational boxes. The educational boxes will provide the children...',
        'href' => 'https://www.ndtv.com/education/iit-alumnus-launches-mission-10k-khushiyan-10000-children-receive-educational-play-boxes',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/06.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'How an IIT Kharagpur alumnus, investment banker, and traveller started a trekking company',
        'category' => 'Alumni Achievement',
        'title' => 'How an IIT Kharagpur alumnus, investment banker, and traveller started a trekking company',
        'summary' => 'Trekmunk is a Delhi-NCR based bootstrapped startup. Apart from regular treks, it hosts trail cleaning treks and escorts doctors to high altitudes to treat the less fortunate...',
        'href' => 'https://yourstory.com/2020/09/iit-kharagpur-alumnus-investment-banker-traveller-trekking-startup',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/02.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'IIT & Super30 alumni launch Uber-like study help app FILO for K12 students',
        'category' => 'Alumni News',
        'title' => 'IIT & Super30 alumni launch Uber-like study help app FILO for K12 students',
        'summary' => 'FILO is a sachet education app that aims to bridge the foundational divide for millions of deserving students of India with a lifeline - a simple video call that connects students with expert...',
        'href' => 'https://www.livemint.com/brand-post/iit-super30-alumni-launch-uber-like-study-help-app-filo-for-k12-students-11606311047505.html',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/04.webp',
        'img_class' => 'sac-card-img--top',
        'alt' => 'Lockdown: IIT Kharagpur alumni to provide financial aid to 10,500 unorganised sector workers',
        'category' => 'Community Impact',
        'title' => 'Lockdown: IIT Kharagpur alumni to provide financial aid to 10,500 unorganised sector workers',
        'summary' => 'The beneficiaries, who will receive financial assistance for six months, include daily wagers in eateries, ward boys of the hostels, laundrymen, tea stall owners, rickshaw-pullers, domestic...',
        'href' => 'https://www.hindustantimes.com/education/lockdown-iit-kharagpur-alumni-to-provide-financial-aid-to-10-500-unorganised-sector-workers/story-QBr2qCFZQ84qWgAaBM93rN.html',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/Alumina.jpg',
        'img_class' => 'sac-card-img--top',
        'alt' => 'IIT Kharagpur develops cutting-edge technology to reduce Red Mud by Alumina refining',
        'category' => 'Institute News',
        'title' => 'IIT Kharagpur develops cutting-edge technology to reduce Red Mud by Alumina refining',
        'summary' => 'IIT Kharagpur and Vedanta Aluminium have developed a process to significantly reduce the generation of bauxite residue, commonly known as red mud, in the alumina refining process. The...',
        'href' => 'https://kgpchronicle.iitkgp.ac.in/iit-kharagpur-develops-cutting-edge-technology-to-reduce-red-mud-by-alumina-refining/',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/grp_photo.jpg',
        'img_class' => 'sac-card-img--top',
        'alt' => '\'Our classes were held where freedom fighters were locked up,\' says Narasimhan Venkatesan Patel, Alumnus of the First Batch at IIT KGP',
        'category' => 'Alumni Achievement',
        'title' => '\'Our classes were held where freedom fighters were locked up,\' says Narasimhan Venkatesan Patel, Alumnus of the First Batch at IIT KGP',
        'summary' => 'Mr. Narasimhan Venkatesan Patel, Former Member of the Railway Board and an Electrical Engineering Alumnus (1951-55) of IIT Kharagpur, shares some interesting anecdotes about the faculty...',
        'href' => 'https://kgpchronicle.iitkgp.ac.in/our-classes-were-held-where-freedom-fighters-were-locked-up-says-narasimhan-venkatesan-patel-alumnus-of-the-first-batch-at-iit-kgp/',
        'external' => true,
        'link_label' => 'Read More',
    ],
    [
        'image' => 'img/news&updates/mou.jpg',
        'img_class' => 'sac-card-img--top',
        'alt' => 'IIT Kharagpur Signs MoU with Uneverse Mobilty, a Kolkata based Startup, for the Development & Commercialization of Sodium Ion Batteries in India',
        'category' => 'Alumni Achievement',
        'title' => 'IIT Kharagpur Signs MoU with Uneverse Mobilty, a Kolkata based Startup, for the Development & Commercialization of Sodium Ion Batteries in India',
        'summary' => 'Indian Institute of Technology Kharagpur signed a Memorandum of Understanding (MoU) with Uneverse Mobility Pvt Ltd, a Kolkata based startup focusing on next generation battery technology...',
        'href' => 'https://kgpchronicle.iitkgp.ac.in/iit-kharagpur-signs-mou-with-uneverse-mobilty-a-kolkata-based-startup-for-the-development-commercialization-of-sodium-ion-batteries-in-india/',
        'external' => true,
        'link_label' => 'Read More',
    ],
];

$sac_footer_nav = [
    ['label' => 'Home', 'href' => 'index.php'],
    ['label' => 'Events', 'href' => 'aam22.php'],
    ['label' => 'Initiatives', 'href' => 'mentorship.php'],
    ['label' => 'Publications', 'href' => 'yearbook.php'],
    ['label' => 'The Team', 'href' => 'team.php'],
    ['label' => 'Sponsors', 'href' => 'sponsors2026.php'],
];

$sac_socials = [
    ['label' => 'Instagram', 'icon' => 'instagram', 'href' => 'https://www.instagram.com/sac.iitkgp/?hl=en'],
    ['label' => 'Facebook', 'icon' => 'facebook', 'href' => 'https://www.facebook.com/iitkgp.alumnicell'],
    ['label' => 'LinkedIn', 'icon' => 'linkedin', 'href' => 'https://www.linkedin.com/company/sac-iitkgp/mycompany/'],
    ['label' => 'YouTube', 'icon' => 'youtube', 'href' => 'https://www.youtube.com/c/StudentsAlumniCellIITKharagpur'],
    ['label' => 'X (Twitter)', 'icon' => 'x-social', 'href' => 'https://x.com/IITKgpAlumni'],
];

function sac_esc($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function sac_icon($name, $size = 18) {
    $s = (int) $size;
    $paths = [
        'arrow-right' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
        'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
        'calendar' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
        'map-pin' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'globe' => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'heart' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
        'network' => '<rect x="16" y="16" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="9" y="2" width="6" height="6" rx="1"/><path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3"/><path d="M12 12V8"/>',
        'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
        'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'linkedin' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
        'youtube' => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
        'x-social' => '<path d="M4 4l11.733 16h4.267l-11.733 -16z"/><path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"/>',
    ];
    $inner = isset($paths[$name]) ? $paths[$name] : '';
    return '<svg class="sac-icon" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <meta name="description" content="Students' Alumni Cell, IIT Kharagpur — connecting alumni and students to strengthen the lifelong KGP legacy.">
    <title>Students' Alumni Cell | IIT Kharagpur</title>
    <link rel="shortcut icon" href="img/favicon_io/Logo2.2.ico" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Prevent theme flash on page load -->
    <script>
        (function () {
            try {
                var saved = window.localStorage.getItem("sac-theme");
                var theme = (saved === "light" || saved === "dark") ? saved : "light";
                document.documentElement.setAttribute("data-theme", theme);
                document.documentElement.style.colorScheme = theme;
            } catch (e) {}
        })();
    </script>

    <!-- Isolated Homepage Stylesheet -->
    <link rel="stylesheet" href="css/sac-home.css?v=9">
</head>
<body class="sac-home">
    <a class="sac-skip-link" href="#main-content">Skip to main content</a>

    <!-- ======================== UNIFIED NAVBAR ======================== -->
    <?php include 'navbar.php'; ?>

    <main id="main-content">
        <!-- ======================== MAIN BUILDING HERO ======================== -->
        <section id="home" class="sac-hero" aria-label="Students' Alumni Cell IIT Kharagpur">
            <div class="sac-hero-bg" role="img" aria-label="IIT Kharagpur Main Building"></div>
            <div class="sac-hero-overlay" aria-hidden="true"></div>

            <div class="sac-hero-content">
                <p class="sac-hero-eyebrow">Students' Alumni Cell &nbsp;&middot;&nbsp; IIT Kharagpur</p>
                <h1 class="sac-hero-title">
                    Connecting Generations.
                    <span class="sac-hero-title-sub">Strengthening the KGP Legacy.</span>
                </h1>
                <p class="sac-hero-copy">
                    The Students' Alumni Cell, IIT Kharagpur, brings alumni and students together to build meaningful
                    connections, share experiences, and strengthen the lifelong bond between the Institute and its
                    global alumni community.
                </p>
                <div>
                    <a class="sac-solid-link" href="#about">
                        Discover SAC <?php echo sac_icon('arrow-right', 15); ?>
                    </a>
                </div>
            </div>

            <a class="sac-scroll-cue" href="#events" aria-label="Scroll to Latest Events">
                <span>Scroll</span>
                <span class="sac-scroll-line" aria-hidden="true"></span>
            </a>
        </section>

        <!-- ============ COMPACT ANNOUNCEMENT BAR (BELOW HERO) ============ -->
        <aside class="sac-announcement-bar" aria-label="SAC announcements" tabindex="0">
            <div class="sac-ticker-track">
                <?php for ($loop = 0; $loop < 2; $loop++): ?>
                    <div class="sac-ticker-group"<?php echo $loop === 1 ? ' aria-hidden="true"' : ''; ?>>
                        <?php foreach ($sac_announcements as $announcement): ?>
                            <div class="sac-ticker-item">
                                <a
                                    class="sac-ticker-link"
                                    href="<?php echo sac_esc($announcement['href']); ?>"
                                    <?php echo !empty($announcement['external']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                                >
                                    <span class="sac-ticker-dot" aria-hidden="true"></span>
                                    <?php if (!empty($announcement['badge'])): ?>
                                        <span class="sac-ticker-badge"><?php echo sac_esc($announcement['badge']); ?></span>
                                    <?php endif; ?>
                                    <span><?php echo sac_esc($announcement['label']); ?></span>
                                    <?php echo sac_icon('arrow-right', 14); ?>
                                </a>
                                <span class="sac-ticker-divider" aria-hidden="true"></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </aside>

        <!-- ======================== EVENTS SECTION ======================== -->
        <section id="events" class="sac-section sac-section--first">
            <div class="sac-container">
                <div class="sac-section-header">
                    <div>
                        <p class="sac-section-eyebrow">What's Happening</p>
                        <h2 class="sac-section-title">Latest &amp; Upcoming Events</h2>
                    </div>
                    <a class="sac-text-link" href="aam22.php">
                        23rd Annual Alumni Meet <?php echo sac_icon('chevron-right', 14); ?>
                    </a>
                </div>

                <div class="sac-carousel-shell" data-carousel aria-label="Latest and upcoming SAC events carousel">
                    <div class="sac-carousel-stage" aria-live="off">
                        <?php $event_count = count($sac_events); ?>
                        <?php foreach ($sac_events as $index => $event): ?>
                            <?php
                                $initial_pos = 'hidden';
                                if ($index === 0) $initial_pos = 'center';
                                elseif ($index === 1) $initial_pos = 'right';
                                elseif ($index === $event_count - 1) $initial_pos = 'left';
                            ?>
                            <article
                                class="sac-carousel-card"
                                data-position="<?php echo $initial_pos; ?>"
                                data-card-title="<?php echo sac_esc($event['title']); ?>"
                            >
                                <div class="sac-card-media">
                                    <img
                                        class="sac-card-img <?php echo sac_esc($event['img_class']); ?>"
                                        src="<?php echo sac_esc($event['image']); ?>"
                                        alt="<?php echo sac_esc($event['alt']); ?>"
                                        loading="lazy"
                                    >
                                    <span class="sac-card-fallback">Event photo unavailable</span>
                                    <span class="sac-badge"><?php echo sac_esc($event['category']); ?></span>
                                </div>
                                <div class="sac-card-body">
                                    <h3 class="sac-card-title"><?php echo sac_esc($event['title']); ?></h3>
                                    <div class="sac-card-meta-row">
                                        <span class="sac-card-meta">
                                            <?php echo sac_icon('calendar', 14); ?>
                                            <?php echo sac_esc($event['date']); ?>
                                        </span>
                                        <span class="sac-card-meta">
                                            <?php echo sac_icon('map-pin', 14); ?>
                                            <?php echo sac_esc($event['venue']); ?>
                                        </span>
                                    </div>
                                    <p class="sac-card-copy"><?php echo sac_esc($event['description']); ?></p>
                                    <div class="sac-card-footer">
                                        <span class="sac-badge"><?php echo sac_esc($event['status']); ?></span>
                                        <a class="sac-text-link sac-card-action" href="<?php echo sac_esc($event['href']); ?>">
                                            <?php echo sac_esc($event['link_label']); ?> <?php echo sac_icon('arrow-right', 13); ?>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="sac-carousel-controls">
                        <button class="sac-carousel-btn" type="button" data-carousel-prev aria-label="Previous event">
                            <?php echo sac_icon('chevron-left', 18); ?>
                        </button>
                        <div class="sac-carousel-dots" aria-label="Event slide selection">
                            <?php foreach ($sac_events as $index => $event): ?>
                                <button
                                    class="sac-carousel-dot"
                                    type="button"
                                    aria-label="Show event <?php echo (int) ($index + 1); ?>"
                                    aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                ></button>
                            <?php endforeach; ?>
                        </div>
                        <button class="sac-carousel-btn" type="button" data-carousel-next aria-label="Next event">
                            <?php echo sac_icon('chevron-right', 18); ?>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======================== ABOUT SECTION ======================== -->
        <section id="about" class="sac-section sac-section--raised">
            <div class="sac-container">
                <div class="sac-section-header sac-section-header--center">
                    <p class="sac-section-eyebrow">Our Purpose</p>
                    <h2 class="sac-section-title">About Us</h2>
                    <p class="sac-section-lead">
                        The Students' Alumni Cell, IIT Kharagpur, is a voluntary student body working under the aegis of
                        the Dean, Alumni Affairs. Through alumni engagement, student interaction, mentorship, career
                        guidance, and institutional initiatives, SAC helps preserve the KGP legacy and build connections
                        that continue beyond graduation.
                    </p>
                </div>

                <div class="sac-audience-grid">
                    <?php foreach ($sac_audiences as $audience): ?>
                        <div class="sac-audience-card">
                            <div class="sac-audience-head">
                                <div class="sac-icon-box">
                                    <?php echo sac_icon($audience['icon'], 19); ?>
                                </div>
                                <span class="sac-audience-label"><?php echo sac_esc($audience['label']); ?></span>
                            </div>
                            <h3 class="sac-audience-title"><?php echo sac_esc($audience['heading']); ?></h3>
                            <p class="sac-audience-body"><?php echo sac_esc($audience['body']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="sac-callout">
                    <div class="sac-callout-copy">
                        <h3 class="sac-callout-title">Help students navigate what comes next</h3>
                        <p class="sac-callout-text">
                            Alumni can contribute through mentorship, career guidance, industry experience, and insight
                            into different career paths via the Alumni Career Assistance Programme (ACAP).
                        </p>
                    </div>
                    <a class="sac-solid-link" href="acap.php">
                        Guide the Next Generation <?php echo sac_icon('arrow-right', 14); ?>
                    </a>
                </div>
            </div>
        </section>

        <!-- ======================== NEWS & UPDATES SECTION ======================== -->
        <section id="stories" class="sac-section">
            <div class="sac-container">
                <div class="sac-section-header">
                    <div>
                        <p class="sac-section-eyebrow">SAC Newsroom</p>
                        <h2 class="sac-section-title">News &amp; Updates</h2>
                    </div>
                    <a
                        class="sac-text-link"
                        href="https://studentsalumnicell-iitkgp.medium.com/"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Visit Alumni Blog <?php echo sac_icon('chevron-right', 14); ?>
                    </a>
                </div>

                <div class="sac-carousel-shell" data-carousel aria-label="News and updates carousel">
                    <div class="sac-carousel-stage" aria-live="off">
                        <?php $story_count = count($sac_stories); ?>
                        <?php foreach ($sac_stories as $index => $story): ?>
                            <?php
                                $initial_pos = 'hidden';
                                if ($index === 0) $initial_pos = 'center';
                                elseif ($index === 1) $initial_pos = 'right';
                                elseif ($index === $story_count - 1) $initial_pos = 'left';
                            ?>
                            <article
                                class="sac-carousel-card"
                                data-position="<?php echo $initial_pos; ?>"
                                data-card-title="<?php echo sac_esc($story['title']); ?>"
                            >
                                <div class="sac-card-media">
                                    <img
                                        class="sac-card-img <?php echo sac_esc($story['img_class']); ?>"
                                        src="<?php echo sac_esc($story['image']); ?>"
                                        alt="<?php echo sac_esc($story['alt']); ?>"
                                        loading="lazy"
                                    >
                                    <span class="sac-card-fallback">News photo unavailable</span>
                                    <span class="sac-badge"><?php echo sac_esc($story['category']); ?></span>
                                </div>
                                <div class="sac-card-body">
                                    <h3 class="sac-card-title"><?php echo sac_esc($story['title']); ?></h3>
                                    <p class="sac-card-copy"><?php echo sac_esc($story['summary']); ?></p>
                                    <div class="sac-card-footer">
                                        <a
                                            class="sac-text-link sac-card-action"
                                            href="<?php echo sac_esc($story['href']); ?>"
                                            <?php echo !empty($story['external']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                                        >
                                            <?php echo sac_esc($story['link_label']); ?> <?php echo sac_icon('arrow-right', 13); ?>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="sac-carousel-controls">
                        <button class="sac-carousel-btn" type="button" data-carousel-prev aria-label="Previous news update">
                            <?php echo sac_icon('chevron-left', 18); ?>
                        </button>
                        <span class="sac-carousel-counter" data-carousel-counter aria-live="polite">1 / <?php echo (int) $story_count; ?></span>
                        <button class="sac-carousel-btn" type="button" data-carousel-next aria-label="Next news update">
                            <?php echo sac_icon('chevron-right', 18); ?>
                        </button>
                    </div>
                </div>

                <div class="sac-stories-cta" id="share-your-story">
                    <p class="sac-stories-cta-text">
                        Are you an alumnus with an achievement, milestone, or story to share? We would love to hear from you.
                    </p>
                    <a class="sac-solid-link" href="mailto:aao@hijli.iitkgp.ac.in?subject=Share%20Your%20Story">
                        Share Your Story <?php echo sac_icon('arrow-right', 14); ?>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- ======================== FOOTER ======================== -->
    <footer class="sac-footer">
        <div class="sac-container">
            <div class="sac-footer-grid">
                <div>
                    <div class="sac-footer-mark">SAC</div>
                    <div class="sac-footer-sub">Students' Alumni Cell</div>
                    <div class="sac-footer-sub">IIT Kharagpur</div>
                    <p class="sac-footer-tagline">
                        Connecting the KGP community across generations, borders, and time.
                    </p>
                </div>

                <div>
                    <h4 class="sac-footer-heading">Navigation</h4>
                    <ul class="sac-footer-list">
                        <?php foreach ($sac_footer_nav as $nav_link): ?>
                            <li>
                                <a class="sac-footer-link" href="<?php echo sac_esc($nav_link['href']); ?>">
                                    <?php echo sac_esc($nav_link['label']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div>
                    <h4 class="sac-footer-heading">Contact SAC</h4>
                    <div class="sac-contact-list">
                        <a class="sac-contact-item" href="mailto:aao@hijli.iitkgp.ac.in">
                            <?php echo sac_icon('mail', 15); ?>
                            <span>aao@hijli.iitkgp.ac.in</span>
                        </a>
                        <a class="sac-contact-item" href="tel:+913222281860">
                            <?php echo sac_icon('phone', 15); ?>
                            <span>03222-281860</span>
                        </a>
                        <div class="sac-contact-item">
                            <?php echo sac_icon('map-pin', 15); ?>
                            <span>Office of Alumni Affairs, IIT Kharagpur,<br>West Bengal &mdash; 721302, India</span>
                        </div>
                        <a
                            class="sac-contact-item"
                            href="https://www.iitkgp.ac.in"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <?php echo sac_icon('globe', 15); ?>
                            <span>iitkgp.ac.in</span>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="sac-footer-heading">Follow SAC</h4>
                    <div class="sac-social-row">
                        <?php foreach ($sac_socials as $social): ?>
                            <a
                                class="sac-social-link"
                                href="<?php echo sac_esc($social['href']); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="<?php echo sac_esc($social['label']); ?>"
                            >
                                <?php echo sac_icon($social['icon'], 17); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="sac-footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Students' Alumni Cell, IIT Kharagpur. All rights reserved.</p>
                <p>Office of Alumni Affairs &amp; International Relations</p>
            </div>
        </div>
    </footer>

    <!-- Isolated Homepage Carousels Script -->
    <script src="js/sac-home.js?v=3" defer></script>
</body>
</html>
