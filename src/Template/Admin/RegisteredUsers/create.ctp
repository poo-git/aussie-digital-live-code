<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Create User</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Create User</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Create User</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
					
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($user, ['url' => '', "id" => "user-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
						<div class="row">
						 <div class="col-sm-6">
                        <div class="form-group has-feedback">
                            <label for="username" class="control-label">Username<span class="required-star">*</span></label>
                           
                                <?php echo $this->Form->input('username', array('type' => 'text', 'class' => 'form-control', "placeholder" => "Username", 'label' => false, "id" => "username")); ?>
                                <span id="already_username_error" class="error"></span>
                            </div>

                        </div>
						<div class="col-sm-6">
                        <div class="form-group has-feedback">
                            <label for="name" class="control-label">Name<span class="required-star">*</span></label>
                            
                                <?php echo $this->Form->input('name', array('class' => 'form-control', "placeholder" => "Name", 'label' => false, "id" => "name")); ?>
                            </div>
                        </div>
						 <div class="col-sm-6">
                        <div class="form-group has-feedback">
                            <label for="email" class="control-label">Email<span class="required-star">*</span></label>
                           
                                <?php echo $this->Form->input('email', array('class' => 'form-control', "placeholder" => "Email", 'label' => false, "id" => "email")); ?>
                                <span id="already_email_error" class="error"></span>
                            </div>
                        </div>
						<div class="col-sm-6">
                        <div class="form-group has-feedback">
                            <label for="phone" class="control-label">Phone</label>
                            
                                <?php echo $this->Form->input('phone_number', array('class' => 'form-control', "placeholder" => "Phone", 'label' => false, "id" => "phone_number")); ?>
                            </div>
                        </div>
						<div class="col-md-12">
							<div class="box-footer">
								<button id="create_user" type="submit" class="btn btn-info pull-right">Submit</button>
							</div>
						 </div>
                    </div>
                    </div>
                    <!-- /.box-body -->
                   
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
                }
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
                    $("#phone_number").addClass("error");
                    $("input#phone_number").after(error);
                }
            }
        });

        $(document).on('keyup', "#username", function () {
            var username = $("#username").val();
            if (username) {
                $.ajax({
                    url: "<?php echo $this->Url->build('user/users/checkUsername'); ?>",
                    type: "post",
                    data: {
                        username: username,
                    },
                    success: function (result) {
                        if (result == 1) {

                            $("#already_username_error").html("Username already used, please try another username.").show();
                            $("#create_user").attr("disabled", 'disabled');
                        } else {
                            $("#already_username_error").html("");
                            $("#create_user").removeAttr("disabled");
                        }
                    }
                });
            }
        });

        $(document).on('keyup', "#email", function () {
            var email = $("#email").val();
            if (email) {
                $.ajax({
                    url: "<?php echo $this->Url->build('user/users/checkEmail'); ?>",
                    type: "post",
                    data: {
                        email: email,
                    },
                    success: function (result) {
                        if (result == 1) {
                            $("#already_email_error").html("Email already used, please try another email.").show();
                            $("#create_user").attr("disabled", 'disabled');
                        } else {
                            $("#already_email_error").html("");
                            $("#create_user").removeAttr("disabled");
                        }
                    }
                });
            }
        });

    });
</script>
