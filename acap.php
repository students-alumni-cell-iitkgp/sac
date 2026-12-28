<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students' Alumni Cell | ACAP</title>
    <link rel="shortcut icon" href="img/favicon_io/Logo2.2.ico" type="image/x-icon" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <link rel="stylesheet" href="css/acap.css?v=6">
</head>

<body>
    <?php include 'navbar.php' ?>

    <header>
        <div class="acap-hero" role="img" aria-label="Alumni Career Assistance Programme banner"></div>
    </header>

    <main>
        <!-- Overview -->
        <section class="section-1">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="panel">
                            <h1>OVERVIEW</h1>
                            <div class="progress">
                                <div id="one" class="progress-bar progress-bar-purple" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p align="justify">
                                The most tedious, confusing and overwhelming time of your student life is the placement
                                season and we here at Students’ Alumni Cell strive to ease the process for you. Through
                                the Alumni Career Assistance Programme (ACAP) we connect you to alumni who have been
                                there, done that and succeeded in achieving the same. We aim to provide the students a
                                seamless placement procedure with the alumni community helping them cross any hurdle
                                that may arise.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics -->
        <section class="section-2 container-fluid p-0">
            <div class="cover">
                <div class="content">
                    <h1>Our Statistics</h1>
                </div>
            </div>
            <div class="numbers-wrap">
                <div class="numbers">
                    <div class="rect">
                        <h1>280</h1>
                        <p>Alumni</p>
                    </div>
                    <div class="rect">
                        <h1>600</h1>
                        <p>Students</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="section-1">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="panel">
                            <h1>HOW IT WORKS</h1>
                            <div class="progress">
                                <div id="two" class="progress-bar progress-bar-purple" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="row acap-details-row">
                                <div class="col-12 col-md-6">
                                    <ul class="acap-details-list">
                                        <li><strong>Student</strong> &mdash; specifying your top 3 companies in preference order.</li>
                                        <li><strong>Alumnus</strong> &mdash; mentioning the company you are currently working for and the company you got placed in via the CDC recruitment procedure.</li>
                                        <li>Each registered alumnus shall be allotted at most 5 mentees &mdash; forming a cohort by the 1st week of October.</li>
                                        <li>An ice breaker session shall be organised for each cohort for initiating communication.</li>
                                    </ul>
                                </div>
                                <div class="col-12 col-md-6 text-center">
                                    <img class="acap-details-img" src="img/acap/5.webp" alt="ACAP Mentorship Cohort" loading="lazy">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Alumni Registration Modal -->
        <div id="modal1" class="modal fade" role="dialog" aria-labelledby="modal1Title" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal1Title">Alumni Registration</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form class="form-horizontal" id="form1">
                            <label for="alum-name">Name</label>
                            <input id="alum-name" placeholder="Name" name="name" type="text" class="validate">
                            <label for="alum-phone">Phone Number</label>
                            <input id="alum-phone" placeholder="Phone Number" name="phoneno" type="text" class="validate">
                            <label for="alum-email">Email</label>
                            <input id="alum-email" placeholder="Email" name="email" type="email" class="validate">
                            <label for="alum-company">Company</label>
                            <input id="alum-company" placeholder="Company Name" name="company" type="text" class="validate">
                            <label for="alum-designation">Designation</label>
                            <input id="alum-designation" placeholder="Company Designation" name="designation" type="text" class="validate">
                            <label for="alum-city">City</label>
                            <input id="alum-city" placeholder="Current City" name="city" type="text" class="validate">
                            <label for="alum-expertise">Areas Of Expertise</label>
                            <input id="alum-expertise" placeholder="Areas Of Expertise" name="expertise" type="text" class="validate">
                            <label for="alum-gradyear">Year of Graduation</label>
                            <input id="alum-gradyear" placeholder="Year of Graduation" name="gradyear" type="text" class="validate">
                            <label for="alum-cdc">Company placed via CDC</label>
                            <input id="alum-cdc" placeholder="Company placed via CDC" name="cdc" type="text" class="validate">
                            <button type="submit" name="login_button" class="btn btn-block btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Students Registration Modal -->
        <div id="modal2" class="modal fade" role="dialog" aria-labelledby="modal2Title" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal2Title">Students Registration</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="form2">
                            <label for="stu-name">Name</label>
                            <input id="stu-name" placeholder="Name" name="name" type="text" class="validate">
                            <label for="stu-roll">Roll Number</label>
                            <input id="stu-roll" placeholder="Roll Number" name="roll" type="text" class="validate">
                            <label for="stu-phone">Phone Number</label>
                            <input id="stu-phone" placeholder="Phone Number" name="phoneno" type="text" class="validate">
                            <label for="stu-email">Email</label>
                            <input id="stu-email" placeholder="Email" name="email" type="email" class="validate">
                            <p class="small text-muted text-justify mb-3">
                                **Please fill in the companies for which you genuinely want to prepare. This will greatly help us in allotting mentors to you.
                            </p>
                            <label for="stu-pc1">Company Name 1</label>
                            <input id="stu-pc1" placeholder="Company Name" name="PC1" type="text" class="validate">
                            <label for="stu-pc2">Company Name 2</label>
                            <input id="stu-pc2" placeholder="Company Name" name="PC2" type="text" class="validate">
                            <label for="stu-pc3">Company Name 3</label>
                            <input id="stu-pc3" placeholder="Company Name" name="PC3" type="text" class="validate">
                            <label for="stu-pc4">Preferred placement field (Eg. Software, Consultancy)</label>
                            <input id="stu-pc4" placeholder="Preferred placement field (Eg. Software, Consultancy)" name="PC4" type="text" class="validate">
                            <button type="submit" name="login_button" class="btn btn-block btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php' ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="js/ACAP.js?v=2"></script>
    <script type="text/javascript">
        $(function () {
            $('#form1').on('submit', function (e) {
                e.preventDefault();
                $.ajax({
                    type: 'post',
                    url: 'acap-rega.php',
                    data: $('#form1').serialize(),
                    success: function (response) {
                        if (response == 0) {
                            swal({
                                title: "INCOMPLETE DETAILS!",
                                text: "Please fill all the details!",
                                icon: "error",
                                buttons: true,
                                dangerMode: true,
                            });
                        } else if (response == 2) {
                            swal({
                                title: "REGISTERED!",
                                text: "Registration successful!",
                                icon: "success",
                                buttons: true,
                                dangerMode: true,
                            }).then(() => {
                                window.location = "acap.php";
                            });
                        } else {
                            alert(response);
                        }
                    }
                });
            });

            $('#form2').on('submit', function (e) {
                e.preventDefault();
                $.ajax({
                    type: 'post',
                    url: 'acapregstu.php',
                    data: $('#form2').serialize(),
                    success: function (response) {
                        if (response == 0) {
                            swal({
                                title: "INCOMPLETE DETAILS!",
                                text: "Please fill all the details!",
                                icon: "error",
                                buttons: true,
                                dangerMode: true,
                            });
                        } else if (response == 2) {
                            swal({
                                title: "REGISTERED!",
                                text: "Registration successful!",
                                icon: "success",
                                buttons: true,
                                dangerMode: true,
                            }).then(() => {
                                window.location = "acap.php";
                            });
                        } else {
                            alert(response);
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>
