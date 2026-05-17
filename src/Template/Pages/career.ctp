<div class="loginPage bg_image">
<section class="slider secBg">
   <div class="social-links topSocialLinks text-center text-md-end pt-3 pt-md-0">
   <a href="#" class="facebook"><img src="./images/fa.png"></a>
   <a href="#" class="twitter"><img src="./images/tw.png"></a>
   <a href="#" class="instagram"><img src="./images/aro.png"></a>
   <a href="#" class="google-plus"><img src="./images/in.png"></a>
   <a href="#" class="linkedin"><img src="./images/new-instagram.png"></a>
   <a href="#" class="linkedin"><img src="./images/youtube.png"></a>
   <a href="#" class="linkedin"><img src="./images/reddit.png"></a>
   <a href="#" class="linkedin"><img src="./images/steemit.png"></a>
   </div>
   <div class="login_form">
   <div class="logind pr-md-5">
    <h2 class="tal">Join Our Team</h2>
    <p>Enter your details below:</p>
    <?php echo $this->Form->create('user', ['url' => '/join-team', "id" => "user_join_form"]); ?>
<div class="form-group">
  <input type="text" name="team_name" id="team_name" class="form-control input-field valid" placeholder="Name">
</div>
<div class="form-group">
  <input type="text" name="team_linkdn_add" id="team_linkdn_add" class="form-control" placeholder="LinkedIn Address">
</div>
<div class="form-group">
<input type="text" id="team_phone" name="team_phone" class="form-control" placeholder="Phone">
</div>
<div class="form-group">
<input type="email" name="team_email" id="team_email" class="form-control" placeholder="Email Address">
</div>
<div class="form-group">
<textarea class="form-control" id="team_interest" name="team_interest" placeholder="Interest"></textarea>
</div>

<div class="form-group pt-3 mb-3">
  <button type="submit" class="btn btn-primary submit-btn btnhover-effect-2" id = "join_team_submit">Submit</button>
</div>
</form>
</div>
   </div>
</section>
</div>

<style type="text/css">
  .error{
    color:red;
  }
</style>
<script src="js/site/jquery.min.js"></script>
<script src="js/site/popper.min.js"></script>
<script src="js/site/bootstrap.min.js"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js'></script>
<script type="text/javascript">
  
  $("#user_join_form").validate({
            rules: {
                team_name: {
                    required: true
                },
                team_linkdn_add: {
                    required: true
                },
                team_phone: {
                    required: true
                },
                team_email: {
                    required: true,
                    email: true,
                },
                team_interest: {
                    required: true
                },
            },
            submitHandler: function(form) {

                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $("#join_team_submit").val("loading...");
                        $("#join_team_submit").attr("disabled", true);
                    },
                    success: function(response) {
                        $("#join_team_submit").val("submit");
                        $("#join_team_submit").attr("disabled", false);
                        $("#join_success_msg").css("display", "block");
                    }
                });
            }
        });

</script>