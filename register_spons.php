<nav class="navbar navbar-light sac-spons-ribbon">
    <span class="sac-spons-ribbon-title">Associate With Us</span>
    <button type="button" name="login" id="login" class="btn sac-spons-ribbon-btn" data-toggle="modal" data-target="#loginModal">Login</button>
</nav>
<div id="loginModal" class="modal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: min(92vw, 460px); min-width: 0;">
           <div class="modal-content">
             <div class="body">
               <div class="modal-header">
                    <h4 class="modal-title">Join with Us</h4>
                    <button  type="button" class="close" data-dismiss="modal">&times;</button>

               </div>
               <div class="modal-body">
                    <form action = "back_spons.php" method = "post">
                    <label for="username" style="margin-bottom:0;">User Name</label>
                    <input type="text" name="username" id="username" class="form-control" autocomplete="none" placeholder="User Name"style="border:0;background-color:#e8e8e8;font-size:0.9em;"/>
                    <br />
                    <label for="designation"style="margin-bottom:0;">Designation</label>
                    <input type="text" name="designation" id="designation" class="form-control"placeholder="Designation"style="border:0;background-color:#e8e8e8;font-size:0.9em;" />
                    <br />
                    <label for="details"style="margin-bottom:0;">Details</label>
                    <input type="text" name="details" id="details" class="form-control"placeholder="details"style="border:0;background-color:#e8e8e8;font-size:0.9em;" />
                    <br />
                    <label for="email"style="margin-bottom:0;">Email</label>
                    <input type="email" name="email" id="email "class="form-control"placeholder="email"style="border:0;background-color:#e8e8e8;font-size:0.9em;">
                    <br>
                    <label for="phonenumber"style="margin-bottom:0;">Phone Number</label>
                    <input type="number" name="phonenumber" id="number" class="form-control"placeholder="Phone Number"autocomplete="none"style="border:0;background-color:#e8e8e8;font-size:0.9em;" />
                    <br />
                    <label for="Address"style="margin-bottom:0;">Address</label>
                    <input type="text" name="address" id="Address" class="form-control"placeholder="Address"style="border:0;background-color:#e8e8e8;font-size:0.9em;" />
                    <br />
                    <button style="margin-left:45%;" type="submit" value = "submit" name="login_button" id="login_button" class="btn btn-lg btn-primary">Login</button>
                    </form>
               </div>
             </div>
           </div>
      </div>
 </div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script>
