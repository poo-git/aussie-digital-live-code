<!--Start Contact Us -->
<div class="paddTop60 ohCon">
    <div class="container">
        <div class="mainHd tac">Contact Us</div>
        <div class="clearfix contactCon">
            <div class="contactImg"><img src="/images/contact_img.jpg" alt=""></div>
            <div class="contactInfo">
                <div class="contactHd">Get <span>in Touch</span></div>
                <div class="infoTxt">
                    Let's connect, we're listening.
                    <span class="location">4A/15-19 Henry St., Loganholme QLD 4129, Australia</span>
                    <span class="email"><a href="mailto:hello@aussiedigital.io">hello@aussiedigital.io</a></span>
                    <span class="time">
                        Business Hours<br>
                        Mon - Fri<br>
                        9:00am to 5:00pm EST
                    </span>
                </div>
            </div>
        </div>
        <div class="paddTop60 contactFormCon">
            <div class="contactHd">Send US <span>A Message</span></div>
            <ul class="formBox">
                <?php echo $this->Form->create('contact', ['url' => '/contact-us', "id" => "contact-form"]); ?>
                <li class="clearfix">
                    <div class="formField half">
                        <label class="fieldHd">Name*</label>
                        <?php echo $this->Form->control('contact_name', ["class" => "formInput", "label" => false, "Placeholder" => "Name"]); ?>
                    </div>
                    <div class="formField half">
                        <label class="fieldHd">Phone</label>
                        <?php echo $this->Form->control('contact_phone', ["class" => "formInput", "label" => false, "Placeholder" => "Phone Number"]); ?>
                    </div>
                </li>
                <li class="clearfix">
                    <div class="formField">
                        <label class="fieldHd">Email*</label>
                        <?php echo $this->Form->control('contact_email', ["class" => "formInput", "label" => false, "Placeholder" => "Email"]); ?>
                    </div>
                </li>
                <li class="clearfix">
                    <div class="formField">
                        <label class="fieldHd">Comment*</label>
                        <?php echo $this->Form->textarea('contact_comment', ["class" => "formInput", "label" => false, "Placeholder" => "Comment", "id" => "contact-comment"]); ?>
                    </div>
                </li>
                <li class="clearfix">
                    <div class="formField" style="overflow: hidden;">
                        <?= $this->Recaptcha->display(); ?>
                    </div>
                </li>
                <li class="clearfix">
                    <div>
                        <span class="btnCon"><input type="submit" value="Send" class="formBtn"></span>
                        <div class="send-loader"><img id="contact_loader" src="" /></div>
                    </div>
                    <span style="color:green;" id="contact_us_msg"></span>
                </li>
            </ul>
        </div>
    </div>
</div>
<!--End Contact Us -->