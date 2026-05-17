<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Create Sub Admin</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Sub Admin</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Create Sub Admin</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
					
                        <?php echo $this->Form->create($user, ['url' => '', "id" => "user-form", "class" => "form-horizontal"]); ?>
						<div class="row">
						<div class="col-sm-4">
                        <div class="form-group has-feedback">
                            <label for="username" class="control-label">Username<span class="required-star">*</span></label>
                            <div class="colsm">
                                <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                <span  id="username_status" style="margin-right: 16px;display: none" class="glyphicon form-control-feedback"></span>
                                <?php echo $this->Form->input('username', array('type' => 'text', 'class' => 'form-control', "placeholder" => "Username", 'label' => false)); ?>
                                <div id="already_username_error" style="color: red;"></div>
                            </div>
                        </div>
                        </div>
						<div class="col-sm-4">
                        <div class="form-group has-feedback">
                            <label for="name" class="control-label">Name<span class="required-star">*</span></label>
                            <div class="colsm">
                                <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                <?php echo $this->Form->input('name', array('class' => 'form-control', "placeholder" => "Name", 'label' => false)); ?>
                            </div>
                        </div>
                        </div>
						<div class="col-sm-4">
                        <div class="form-group has-feedback">
                            <label for="email" class="control-label">Email<span class="required-star">*</span></label>
                            <div class="colsm">
                                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                                <span  id="email_status" style="margin-right: 16px;display: none" class="glyphicon form-control-feedback"></span>
                                <?php echo $this->Form->input('email', array('class' => 'form-control', "placeholder" => "Email", 'label' => false)); ?>
                                <div id="already_email_error" style="color: red;"></div>
                            </div>
                        </div>
                        </div>
						<div class="col-sm-4">
                        <div class="form-group has-feedback">
                            <label for="phone_number" class="control-label">Phone No.<span class="required-star">*</span></label>
                            <div class="colsm">
                              <span  id="phone_status" style="margin-right: 16px;display: none" class="glyphicon glyphicon-phone form-control-feedback"></span>
                                <?php echo $this->Form->input('phone_number', array('class' => 'form-control', "placeholder" => "Phone Number", 'label' => false)); ?>
                                <div id="already_phone_error" style="color: red;"></div>
                            </div>
                        </div>
                        </div>
						<div class="col-sm-4">
                        <div class="form-group has-feedback">
                            <label for="password" class="control-label">Password<span class="required-star">*</span></label>
                            <div class="colsm">
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                                <?php echo $this->Form->input('password', array('class' => 'form-control', "placeholder" => "Password", 'label' => false)); ?>
                            </div>
                        </div>
                        </div>
						<div class="col-sm-4">
                        <div class="form-group has-feedback">
                            <label for="confirm_password" class="control-label">Confirm Password<span class="required-star">*</span></label>
                            <div class="colsm">
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                                <?php echo $this->Form->input('confirm_password', array('type' => 'password', 'class' => 'form-control', "placeholder" => "Confirm Password", 'label' => false)); ?>
                            </div>
                        </div>
                        </div>
                        </div>
                    
                    <!-- /.box-body -->
                    <div class="box-footer text-right">
                        <button type="submit" class="btn btn-info" id="register_submit">Create Sub Admin</button>
                    </div>
					</div>
                    <!-- /.box-footer -->
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>

</div>

<script>

    $(document).ready(function () {

        $("#user-form").validate({
            rules: {
                username: {
                    required: true,
                    minlength : 4
                },
                name: {
                    required: true,
                },
                email: {
                    required: true,
                },
                phone_number: {
                  required: true,
                  number: true,
                  minlength: 8,
                  maxlength:12
                },
                password: {
                    required: true,
                },
                confirm_password: {
                    required: true,
                    equalTo: "#password"
                },
            },
        });

        $(document).on('keyup', "#phone-number", function () {
            var phone = $("#phone-number").val();
            if (phone) {
                $.ajax({
                    url: "<?php echo $this->Url->build('admin/subAdmin/checkPhonenumber'); ?>",
                    type: "post",
                    data: {
                        phone: phone,
                    },
                    beforeSend: function () {
                        $("#phone_loader").attr("src", "<?php echo $this->Url->build('/images/loader.gif'); ?>");
                    },
                    success: function (result) {
                        console.log(result);
                        if (result == 1) {
                            $("#phone_status").css("color", "red");
                            $("#phone_status").css("display", "block");
                            $("#phone_status").removeClass("glyphicon-ok");
                            $("#phone_status").addClass("glyphicon-remove");
                            $("#already_phone_error").html("phone already used, please try another phone.");
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            $("#phone_status").css("color", "green");
                            $("#phone_status").css("display", "block");
                            $("#phone_status").removeClass("glyphicon-remove");
                            $("#username_status").addClass("glyphicon-ok");
                            $("#already_phone_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });

        $(document).on('keyup', "#username", function () {
            var username = $("#username").val();
            if (username) {
                $.ajax({
                    url: "<?php echo $this->Url->build('admin/subAdmin/checkUsername'); ?>",
                    type: "post",
                    data: {
                        username: username,
                    },
                    beforeSend: function () {
                        $("#username_loader").attr("src", "<?php echo $this->Url->build('/images/loader.gif'); ?>");
                    },
                    success: function (result) {
                        console.log(result);
                        if (result == 1) {
                            $("#username_status").css("color", "red");
                            $("#username_status").css("display", "block");
                            $("#username_status").removeClass("glyphicon-ok");
                            $("#username_status").addClass("glyphicon-remove");
                            $("#already_username_error").html("Username already used, please try another username.");
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            $("#username_status").css("color", "green");
                            $("#username_status").css("display", "block");
                            $("#username_status").removeClass("glyphicon-remove");
                            $("#username_status").addClass("glyphicon-ok");
                            $("#already_username_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });

        $(document).on('keyup', "#email", function () {
            var email = $("#email").val();
            if (email) {
                $.ajax({
                    url: "<?php echo $this->Url->build('admin/subAdmin/checkEmail'); ?>",
                    type: "post",
                    data: {
                        email: email,
                    },
                    beforeSend: function () {
                        $("#email_loader").attr("src", "<?php echo $this->Url->build('/images/loader.gif'); ?>");
                    },
                    success: function (result) {
                        if (result == 1) {
                            $("#email_status").css("color", "red");
                            $("#email_status").css("display", "block");
                            $("#email_status").removeClass("glyphicon-ok");
                            $("#email_status").addClass("glyphicon-remove");
                            $("#already_email_error").html("Email already used, please try another email.");
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            $("#email_status").css("color", "green");
                            $("#email_status").css("display", "block");
                            $("#email_status").removeClass("glyphicon-remove");
                            $("#email_status").addClass("glyphicon-ok");
                            $("#already_email_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });

    });
</script>
