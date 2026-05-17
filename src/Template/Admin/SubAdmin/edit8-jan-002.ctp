<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>User</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">edit-user</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Edit User</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($user, ['url' => '', "id" => "user-form", "class" => "form-horizontal"]); ?>
                        <!--<form class="form-horizontal">-->
                        <div class="form-group has-feedback">
                            <label for="username" class="col-sm-4 control-label">Username<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                <span  id="username_status" style="margin-right: 16px;display: none" class="glyphicon form-control-feedback"></span>
                                <?php echo $this->Form->input('username', array('class' => 'form-control', "placeholder" => "Username", 'label' => false)); ?>
                                <div id="already_username_error" style="color: red;"></div>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="name" class="col-sm-4 control-label">Name<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <span class="glyphicon glyphicon-user form-control-feedback"></span>
                                <?php echo $this->Form->input('name', array('class' => 'form-control', "placeholder" => "Name", 'label' => false)); ?>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="phone_number" class="col-sm-4 control-label">Phone Number<span class="required-star">*</span></label>

                            <div class="col-sm-4">
                                <span class="glyphicon glyphicon-phone form-control-feedback"></span>
                                <?php echo $this->Form->input('phone_number', array('class' => 'form-control', "placeholder" => "Phone Number", 'label' => false)); ?>
                                  <div id="already_phone_error" style="color: red;"></div>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="email" class="col-sm-4 control-label">Email<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                                <span  id="email_status" style="margin-right: 16px;display: none" class="glyphicon form-control-feedback"></span>
                                <?php echo $this->Form->input('email', array('class' => 'form-control col-md-7 col-xs-12', 'label' => false, "type" => "email")); ?>
                                <div id="already_email_error" style="color: red;"></div>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right" id="register_submit">Update</button>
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
                        //$("#username_loader").attr("src", "<?php echo $this->Url->build('/images/loader.gif'); ?>");
                    },
                    success: function (result) {
                        console.log(result);
                        if (result == 1) {
                            $("#username_status").css("color", "red");
                            $("#username_status").css("display", "block");
                            $("#username_status").removeClass("glyphicon-ok");
                            $("#username_status").addClass("glyphicon-remove");
                            $("#already_phone_error").html("Phone number already used, please try another phone number.");
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            $("#username_status").css("color", "green");
                            $("#username_status").css("display", "block");
                            $("#username_status").removeClass("glyphicon-remove");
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
