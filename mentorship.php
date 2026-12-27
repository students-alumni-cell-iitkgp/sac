<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Students' Alumni Cell | SAMP</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
    <!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css"
        integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous"> -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->
    <link rel="stylesheet" href="css/SAMP_style.css?v=2" />
    <link rel="stylesheet" href="css/SAMP_mobile-style.css">
    <link rel="shortcut icon" href="..\img\favicon_io\Logo2.2.ico" type="image/x-icon">
    <style>
    .btn-outline-primary:hover, .btn-outline-primary:active, .btn-outline-primary:visited {
        background-color: #00416d !important;
        border-color: #00416d !important;
        color:white !important;
    }
    #linktoSAMP:hover{
        color:white !important;
    }
    .btn-outline-primary{
        color:  #00416d !important;
        border-color:  #00416d !important;
    }
    .height{
        height:450px;
    }
    @media only screen and (max-width:998px){
        .height{
        height:600px;
     }
    }
</style>

</head>

<body>
    <?php include 'navbar.php' ?>
    <header>
        <div class="container text-center">
            <div class="row">
                <div class="col-md-7 col-sm-12  text-white">

                    <h1></h1>
                    
                    <h1 style="text-align: left;"></h1>

                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="section-1">
            <div class="container text-center">
                <div class="row">
                    <div class="col-md-12 col-12">
                        <div class="panel text-center">
                            <h1 class="text-center">About the Programme</h1>
                            <div class="progress" style="height:0.4rem;">
                                <div id="one" class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100"
                                    aria-valuemin="0" aria-valuemax="100" style="height:0.4rem;"></div></div>
                            <p class="pt-4" style="opacity: 1" align="justify">
                                Student Alumni Mentorship Programme (SAMP) is a unique initiative undertaken by the
                                Students' Alumni Cell, IIT Kharagpur.
                                Through this programme students are connected with alumni who serve both as a guide and
                                a source of inspiration for them.
                                SAMP is launched with the goal of keeping the alumni connected to their alma mater as
                                well as share their valuable experience with the current students.
                            </p>
                            <br>
                            <button class="btn btn-outline-primary justify-content-center" onclick="mentorship()">
                                <i class="fa fa-book"></i> <a id="linktoSAMP" href="https://sac.iitkgp.ac.in/mentorship/" target="_blank" style="color: #00416d">Mentorship Portal</a>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-2 container-fluid p-0">
            <div class="cover">
                <div class="overlay"></div>
                <div class="content text-center">
                    <h1>Our Statistics :</h1>
                    <!-- <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Vitae, eum?
                    </p> -->
                </div>
            </div>
            <div class="container-fluid text-center">
                <div class="numbers d-flex flex-md-row flex-wrap justify-content-center">
                    <div class="rect">
                        <h1>120</h1>
                        <p>Mentors</p>
                    </div>
                    <div class="rect">
                        <h1>400</h1>
                        <p>Mentees</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-1">
            <div class="container text-center">
                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="panel text-left height">
                            <h1>Framework of the Programme</h1>
                            <div class="progress" style="height:0.4rem;">
                                <div id="three" class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100"
                                    aria-valuemin="0" aria-valuemax="100" style="height:0.4rem;" ></div>
                            </div>
                            <p class="pt-4" style="opacity: 1" align="justify">
                                Student Alumni Mentorship Programme facilitates a medium where the student connects with
                                an Alumnus from a field he has a profound interest in. The Alumni share their vast
                                repository of personal experiences and help students improve insight in many diverse
                                aspects of life. In the process of learning the ropes he takes home so much more from
                                the guide, coach, supporter and motivator, he finds in his mentor.

                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="panel text-left height">
                            <h1>Connecting with our Alumni</h1>
                            <div class="progress" style="height:0.4rem;">
                                <div id="two" class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100"
                                    aria-valuemin="0" aria-valuemax="100" style="height:0.4rem;"></div>
                            </div>
                            <p class="pt-4" style="opacity: 1" align="justify">
                                The Student Alumni Mentorship Programme is an active step to keep the alumni in
                                touch with all the happenings at IIT Kharagpur. The Institute has undergone many changes
                                from time to time, while some are very evident there are also many subtle changes and
                                transitions the Institute is undergoing. With an all year round interaction with the
                                students, this initiative ensures that the Alumni are in the know of the events as they
                                occur and helps them relive their own KGP days.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Section 4 -->
        <section class="section-4">
        <div class="container text-center">
                <div class="row">
                    <div class="col-md-12 col-12">
            <iframe id="iframe_container" webkitallowfullscreen="" mozallowfullscreen="" allowfullscreen=""
                src="https://prezi.com/embed/4zvbjzz_cb-w/?bgcolor=ffffff&amp;lock_to_path=0&amp;autoplay=1&amp;autohide_ctrls=0&amp;landing_data=bHVZZmNaNDBIWnNjdEVENDRhZDFNZGNIUE1vbGxLeUtRdXkycVhRdXRFSnl1ZnJUYnVZUy83ajVCVEFyUThBVlFqUT0&amp;landing_sign=1SVtH5kwPfthIk3XOVRVH2fgKGozX45M83gki9TR_Jg"
                width="100%" height="500" frameborder="0"></iframe>
                            </div>
                            </div>
                            </div>

        </section>

        <?php include 'footer.php' ?>
		<!-- <?php include 'preloader.php' ?> -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
            integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
            </script> -->
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
            integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
            </script>
        <script src="js/SAMP.js"></script>
        <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/gsap-latest-beta.min.js"></script>
        <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/ScrollTrigger.min.js"></script>
        <script>
			$( "#one,#two,#three,#four").each(function( ) {
   $(this).addClass("progress-bar-purple");
});
function mentorship(){
    window.location.href = "https://sac.iitkgp.ac.in/mentorship/";
}
gsap.from('header', { opacity: 0, duration: 1 })
    gsap.from('header h1', { opacity: 0, duration: 2, x: -200 })
    gsap.from('header h6', { opacity: 0, duration: 2, x: -500 })


    gsap.from('.nav-item', {
      scrollTrigger: {
        trigger: '.nav-item',
        toggleActions: "play none none none"
      },
      opacity: 0,
      duration: 1,
      x: -200
    });


    gsap.from('.section-1 h1', {
      scrollTrigger: {
        trigger: '.section-1 h1',
        toggleActions: "play none none none"
      },
      opacity: 0,
      duration: 1,
      x: -200
    });

    gsap.from('.section-1 p', {
      scrollTrigger: {
        trigger: '.section-1 p',
        toggleActions: "play none none none"
      },
      opacity: 0,
      duration: 2.0,
    });

    gsap.from('.section-1 img', {
      scrollTrigger: {
        trigger: '.section-1 img',
        toggleActions: "play none none none"
      },
      opacity: 0,
      duration: 1.5,
      x: 200
    });

    var arr = document.getElementsByClassName("x");
    for (var i = 0; i < arr.length; i++) {

      gsap.from(arr[i], {
        scrollTrigger: {
          trigger: arr[i],
          toggleActions: "play none none none"
        },
        opacity: 0,
        duration: 1.5,
        x: -200
      });

    }
    var img_arr = document.getElementsByClassName("image");
    for (var i = 0; i < img_arr.length; i++) {

      gsap.from(img_arr[i], {
        scrollTrigger: {
          trigger: img_arr[i],
          toggleActions: "play none none none",
          start: "top center"
        },
        opacity: 0,
        duration: 1.5,
      });

    }

        </script>
</body>

</html>