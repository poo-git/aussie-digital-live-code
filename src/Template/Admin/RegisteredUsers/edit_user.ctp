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
                        <?php echo $this->Form->create($user, ['url' => '', "id" => "profile-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
                        <!--<form class="form-horizontal">-->
						<div class="row">
						<div class="col-md-4">
                        <div class="form-group has-feedback">
                            <label for="username" class="control-label">Username<span class="required-star">*</span></label>
                            <div class="colsm">
                                <span  id="username_status" style="display: none" class="glyphicon form-control-feedback"></span>
                                <?php echo $this->Form->input('username', array('class' => 'form-control', "placeholder" => "Username", 'label' => false)); ?>
                                <div id="already_username_error" style="color: red;"></div>
                            </div>
                        </div>
                        </div>
						<div class="col-md-4">
                        <div class="form-group">
                            <label for="name" class="control-label">Name<span class="required-star">*</span></label>
                            <div class="colsm">
                                <?php echo $this->Form->input('name', array('class' => 'form-control', "placeholder" => "Name", 'label' => false)); ?>
                            </div>
                        </div>
                        </div>
						<div class="col-md-4">
                        <div class="form-group">
                            <label for="phone_number" class="control-label">Phone Number<span class="required-star">*</span></label>

                            <div class="colsm">
                                <?php echo $this->Form->input('phone_number', array('class' => 'form-control', 'id' => 'phone-number', "placeholder" => "Phone Number", 'label' => false)); ?>
                            </div>
                            <label id="already_phone_error" class="error"></label>
                        </div>
                        </div>
                        <!--added by niraj lal rahi -->
						<div class="col-md-4">
                        <div class="form-group">
                            <label for="phone_number" class="control-label">2FA</label>

                            <div class="colsm">
                                <?php //echo $this->Form->radio('second_verification', ['Y', 'N']); ?>
                               <input type="radio" name="second_verification" value="Y" <?php echo $user->second_verification == 'Y' ? 'checked' : '';?> > Yes &nbsp;&nbsp;
                                <input type="radio" name="second_verification" value="N" <?php echo $user->second_verification == 'N' ? 'checked' : '';?>> No
                            </div>
                        </div>
                        </div>
                        <!-- end here -->

                        <!--added by Vibhor Tyagi -->
						<div class="col-md-4">
                        <div class="form-group">
                            <label for="phone_number" class="control-label">Staking Status</label>

                            <div class="colsm">
                                <?php //echo $this->Form->radio('second_verification', ['Y', 'N']); ?>
                               <input type="radio" name="is_stake" value="1" <?php echo $user->is_stake == '1' ? 'checked' : '';?> > Yes &nbsp;&nbsp;
                                <input type="radio" name="is_stake" value="0" <?php echo $user->is_stake == '0' ? 'checked' : '';?>> No
                            </div>
                        </div>
                        </div>
                        <!-- end here -->

                        <!--added by Vibhor Tyagi -->
						<div class="col-md-4">
                        <div class="form-group">
                            <label for="phone_number" class="control-label">Exchange Approve</label>

                            <div class="colsm">
                                <?php //echo $this->Form->radio('second_verification', ['Y', 'N']); ?>
                               <input type="radio" name="is_exchange_approve" value="1" <?php echo $user->is_exchange_approve == '1' ? 'checked' : '';?> > Yes &nbsp;&nbsp;
                                <input type="radio" name="is_exchange_approve" value="0" <?php echo $user->is_exchange_approve == '0' ? 'checked' : '';?>> No
                            </div>
                        </div>
                        </div>
                        <!-- end here -->

                        <!--added by Vibhor Tyagi -->
						<div class="col-md-4">
                        <div class="form-group">
                            <label for="phone_number" class="control-label">Tradezy Approve</label>

                            <div class="colsm">
                                <?php //echo $this->Form->radio('second_verification', ['Y', 'N']); ?>
                               <input type="radio" name="is_tradezy_approve" value="1" <?php echo $user->is_tradezy_approve == '1' ? 'checked' : '';?> > Yes  &nbsp;&nbsp;
                                <input type="radio" name="is_tradezy_approve" value="0" <?php echo $user->is_tradezy_approve == '0' ? 'checked' : '';?>> No
                            </div>
                        </div>
                        </div>
                        <!-- end here -->
						<div class="col-md-4">
                        <div class="form-group">
                            <label for="email" class="control-label">Email<span class="required-star">*</span></label>
                            <div class="colsm">
                                <?php echo $this->Form->input('email', array('class' => 'form-control col-xs-12', 'label' => false, "type" => "email")); ?>
                            </div>
                        </div>
                        </div>
						<div class="col-md-4">
                        <div class="form-group">
                            <label for="image" class="control-label">Upload profile picture</label>
                            <div class="colsm">
                                <?php echo $this->Form->input('image', array('class' => 'form-control col-xs-12', 'label' => false, "type" => "file")); ?>
                            </div>
                        </div>
                        </div>
						
                        <?php if ($user->image) { ?>
						<div class="col-md-4">
                            <div class="form-group">
                                <label for="pic" class="control-label">Profile picture</label>
                                <div class="colsm">
                                    <?php echo $this->Html->image("/uploads/user/$user->image", ['alt' => 'userpic', "class" => "img-responsive img-thumbnail", "width" => "100", "height" => "100"]); ?>
                                </div>
                            </div>
                            </div>
                        <?php } ?>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Update Profile</button>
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
        $("#profile-form").validate({
            rules: {
                username: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true
                },
                name: {
                    required: true,
                },
                phone_number: {
                  required: true,
                  number: true,
                  minlength: 8,
                  maxlength:12
                },
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "username") {
                    $("#username").addClass("error");
                    $("input#username").after(error);
                }
                if (element.attr("name") == "email") {
                    $("#email").addClass("error");
                    $("input#email").after(error);
                }
                if (element.attr("name") == "name") {
                    $("#name").addClass("error");
                    $("input#name").after(error);
                }
                if (element.attr("name") == "phone_number") {
                    $("#phone-number").addClass("error");
                    $("input#phone-number").after(error);
                }
            }
        });

        $(document).on('keyup', "#username", function () {
            var username = $("#username").val();
            if (username) {
                $.ajax({
                    url: "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'checkUsername']); ?>",
                    type: "post",
                    data: {
                        username: username,
                    },
                    success: function (result) {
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
            } else {
                $("#username_status").css("display", "none");
            }
        });

        $(document).on('keyup', "#phone-number", function() {
            var phone = $("#phone-number").val();
            if (phone) {
                $.ajax({
                    url: "<?php echo $this->Url->build('user/users/checkPhonenumber'); ?>",
                    type: "post",
                    data: {
                        phone: phone,
                    },
                    beforeSend: function() {
                        $("#phone_loader").show();
                    },
                    success: function(result) {
                        $("#phone_loader").hide();
                        if (result == 1) {

                            $("#already_phone_error").html("phone number already used.").show();
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            //                            $("#already_phone_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });
    });
</script>
