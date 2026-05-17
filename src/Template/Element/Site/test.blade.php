<div class="black-bg clearfix" id="signup-popup" style="display: none;">
    <div class="display-table">
        <div class="display-table-cells">
            <div class="loginBox">
                <div class="login-icon">
                    <div class="display-table">
                        <div class="display-table-cell">
                            <img src="/images/sign-icon.png" alt="" />
                        </div>
                    </div>
                </div>
                <div class="close-btn"><img src="/images/close-btn.png" alt="" /></div>
                <div class="heads text-center" id="register_welcome_msg">Sign Up</div>
                <span class="text-center" id="2FA_msg">Sign up to start your session </span>
                <span class="second_verification_msg" style="color: green;text-align: center;"></span>
                <div id="second_step" style="display: none;" class="login-forms">
<!--                    --><?php //echo $this->Form->create('user', ['url' => 'user/users/second_step_verification', "id" => "secondStepForm"]); ?>
<!--                    <div class="form-group" style="text-align: center">-->
<!--                        <img id="qrImage" src="/img/blank.png" alt="2FA">-->
<!--                    </div>-->
<!--                    <div class="form-group clearfix">-->
<!--                        <div class="half mobile-half pull-left" style="width: 100%;">-->
<!--                            <div class="relative input-loader-box clearfix">-->
<!--                                --><?php //echo $this->Form->control('verification_code', ["class" => "form-control", "label" => false, "Placeholder" => "Verification Code", "id" => "verification_code"]); ?>
<!--                            </div>-->
<!--                            <label id="invalid_code_msg" class="error"></label>-->
<!--                        </div>-->
<!--                        --><?php //echo $this->Form->control("secret_key", ["type" => "hidden", "id" => "secret_key"]); ?>
<!--                        --><?php //echo $this->Form->control("second_step_id", ["type" => "hidden", "id" => "second_step_id"]); ?>
<!--                    </div>-->
<!---->
<!--                    <div class="form-group clearfix">-->
<!--                        <div class="submit-btn relative">-->
<!--                            <input type="submit" value="Verify" id="second_step_submit">-->
<!--                            <div class="loader"><img id="verify_loader" src="/images/loader.gif" alt="loader" style="display: none;"></div>-->
<!--                        </div>-->
<!--                    </div>-->
                    <span>Note: You have successfully registered. Please check your mail to verify your account.</span>
<!--                    <span><strong>Note: It is recommended that you should complete this step, however it can be done later also.</strong></span>-->
                    </form>
                </div>
                <div class="login-forms" id="user_register_form">

                    <?php echo $this->Form->create('user', ['url' => 'user/register', "id" => "registerForm"]); ?>
                    <div class="form-group clearfix">
                        <div class="half mobile-half pull-left">
                            <label>User Name*</label>
                            <div class="relative input-loader-box clearfix">
                                <?php echo $this->Form->control('username', ["class" => "form-control", "label" => false, "Placeholder" => "Username", "autocomplete" => "off", "id" => "register-username"]); ?>
                                <div class="input-loader"><img id="username_loader" alt="loader" style="display: none;" src="/images/loader.gif"></div>
                            </div>
                            <label id="already_username_error" class="error"></label>
                        </div>
                        <div class="half pull-right">
                            <label>Name*</label>

                            <?php echo $this->Form->control('name', ["class" => "form-control", "label" => false, "Placeholder" => "Name"]); ?>
                        </div>
                    </div>
                    <div class="form-group clearfix">
                        <div class="half mobile-half pull-left">
                            <label>Email*</label>
                            <div class="relative input-loader-box clearfix">
                                <?php echo $this->Form->control('email', ["class" => "form-control", "label" => false, "Placeholder" => "Email", "id" => "register-email"]); ?>
                                <div class="input-loader"><img id="email_loader" alt="loader" style="display: none;" src="/images/loader.gif"></div>
                            </div>
                            <label id="already_email_error" class="error"></label>
                        </div>
                        <div class="half pull-right">
                            <label>Phone No.*</label>
                            <div class="relative input-loader-box clearfix">
                            <?php echo $this->Form->control('phone_number', ["class" => "form-control", "label" => false, "Placeholder" => "Phone Number"]); ?>
                            <div class="input-loader"><img id="phone_loader" alt="loader" style="display: none;" src="/images/loader.gif"></div>
                          </div>
                        </div>
                        <label id="already_phone_error" class="error"></label>
                    </div>
                    <div class="form-group clearfix">
                        <div class="half mobile-half pull-left">
                            <label>Password*</label>
                            <?php echo $this->Form->control('password', ["class" => "form-control", "label" => false, "Placeholder" => "Password", "id" => "sign-password"]); ?>
                        </div>
                        <div class="half pull-right">
                            <label>Referral Code</label>
                            <?php echo $this->Form->control('referral_code', ["class" => "form-control", "label" => false, "Placeholder" => "Referral Code", "value" => isset($refer_code) ? $refer_code : ""]); ?>
                        </div>
                    </div>
                    <div class="form-group clearfix">
                        <div class="half mobile-half pull-left">
                            <label>Retype Password*</label>
                            <?php echo $this->Form->control('confirm_password', ["type" => "password", "class" => "form-control", "label" => false, "Placeholder" => "Retype Password", "id" => "confirm_password"]); ?>
                        </div>
                        <div class="half mobile-half pull-right">
                            <label>Country*</label>
                            <?php echo $this->Form->control('country', ['options' => $countries, "class" => "form-control country_dropdown", "label" => false, "id" => "country", "empty" => "--Select Country--"]); ?>
                            <span class = "select_error" style="color:#d41818!important;font-size: 15px!important;line-height: 14px;margin-top: 8px;"></span>
                        </div>
                    </div>
                    <div class="form-group clearfix">
                        <div class="pull-left">
                            <div class="form-group clearfix">
                                 <?= $this->Recaptcha->display(); ?>
                                <!--<h2 type="text" id="mainCaptcha1"></h2>
                                <p><input type="button" id="refresh1"  value = "REFRESH" onclick="Captcha();"/></p>
                                <input type="text" id="txtInput1" class="form-control" style="width:110%" autocomplete="off"/>

                                <span style="color:red" id = "error-captcha1"></span>-->
                                 <label class="error-message error" style="display: none"></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group clearfix">
                        <div class="">
                            <div class="custom-checkbox">
                                <label class="checkbox-container">I Agree with the <a href="/terms-conditions" target="_blank" style="color:white;">Terms &amp; Conditions.</a>
                                    <input type="checkbox" name="agree_condition" id="agree_condition">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <label id="register_error_msg" class="error" style="text-align: center;"></label>
                    <div class="form-group clearfix">
                        <div class="submit-btn relative">
                            <input type="submit" value="Register" id="register_submit">
                            <div class="loader"><img id="register_loader" src="/images/loader.gif" alt="loader" style="display: none;"></div>
                        </div>
                    </div>
                    </form>
                    <div class="text-center clearfix">
                        <span class="dont-have-account">Have an Account ?<a class="login-btn">Sign In</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>