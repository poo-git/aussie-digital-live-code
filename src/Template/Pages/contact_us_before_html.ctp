<!--Start Contact Us -->
<div class="paddTop60 ohCon">
    <div class="container">
	<div class="row">
	<div class="col-md-6">
        <div class="mainHd tac">Contact Us</div>
        <div class="clearfix contactCon">
            <div class="contactImg"><img src="/images/login-image.png" alt=""></div>
            <div class="contactInfo">
                <div class="contactHd">Get <span>in Touch</span></div>
                <div class="infoTxt">
                    Let's connect, we're listening.
                    <span class="location">4A/15-19 Henry St., Loganholme QLD 4129, Australia</span>
                    <span class="email"><a href="mailto:hello@aussiedigital.io">hello@aussiedigital.io</a></span>
                    <span class="time"><br/>
                        <strong>Business Hours</strong></br>
                        Mon - Fri<br>
                        9:00am to 5:00pm EST
                    </span>
                </div>
            </div>
        </div>
		</div>
		<div class="col-md-6">
        <div class="paddTop60 contactFormCon">
            <!--<div class="contactHd">Send US <span>A Message</span></div>-->
            <ul class="formBox">
                <?php echo $this->Form->create('contact', ['url' => '/contact-us', "id" => "contact-form"]); ?>
                <li class="clearfix">
                    <div class="formField half">
                        <label class="fieldHd">Name*</label>
                        <?php echo $this->Form->control('contact_name', ["class" => "form-control formInput", "label" => false, "Placeholder" => "Name"]); ?>
                    </div>
                    <div class="formField half">
                        <label class="fieldHd">Phone</label>
                        <?php echo $this->Form->control('contact_phone', ["class" => "form-control formInput", "label" => false, "Placeholder" => "Phone Number"]); ?>
                    </div>
                </li>
                <li class="clearfix">
                    <div class="formField">
                        <label class="fieldHd">Email*</label>
                        <?php echo $this->Form->control('contact_email', ["class" => "form-control formInput", "label" => false, "Placeholder" => "Email"]); ?>
                    </div>
                </li>
                <li class="clearfix">
                    <div class="formField catptcha">
                        <label class="fieldHd">Comment*</label>
                        <?php echo $this->Form->textarea('contact_comment', ["class" => "form-control formInput", "label" => false, "Placeholder" => "Comment", "id" => "contact-comment"]); ?>
                    </div>
                </li>
                <li class="clearfix">
                    <div class="formField" style="overflow: hidden;">
                        <?= $this->Recaptcha->display(); ?>
                    </div>
                </li>
                <li class="clearfix">
                    <div>
                        <span class="btnCon"><button type="submit" class="btn btn-primary submit-btn btnhover-effect-2">Send</button></span>
                        <div class="send-loader"><img id="contact_loader" src="" /></div>
                    </div>
                    <span style="color:green;" id="contact_us_msg"></span>
                </li>
            </ul>
        </div>
        </div>
    </div>
	</div>
</div>

<style>
.paddTop60.ohCon{padding:30px 0px 50px 0px;}
.contactFormCon{padding-top:41px;width: 92%;margin: 0 auto;}
.ohCon .mainHd{font-size: 35px;	color: #242424;font-family: 'Oswald';
font-weight: 700; text-align: left; text-transform: uppercase;}
.contactCon img{width:100%;}
.contactHd{font-size: 22px; padding: 15px 0px 0px 0px;font-family: sans-serif;	}
.contactFormCon .formField .fieldHd{margin-bottom:0px;}
.contactFormCon .formField{margin-bottom:12px;}
.contactFormCon .formField.catptcha .form-control{margin-bottom:16px; height:110px;}
.contactFormCon .formField .form-control{font-size:14px;height: 40px;}
.contactInfo .infoTxt{font-size:15px;}
@media(max-width:768px){
.contactFormCon{padding-top:20px;width: 98%;margin: 0 auto;}
.paddTop60.ohCon { padding: 60px 0px 15px 0px;}
.ohCon .mainHd{font-size: 25px;}
}
</style>
<!--End Contact Us -->