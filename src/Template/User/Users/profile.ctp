

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Profile
        </h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">profile</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary userProfile">
                    <!--<div class="box-header with-border">
                        <h3 class="box-title">Profile</h3>
                    </div>-->
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($user, ['url' => '/user/profile', "id" => "profile-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
                        <!--<form class="form-horizontal">-->
						<div class="row">
                        <div class="form-group col-sm-4 ">
                            <label for="username" class="control-label">Username<span class="required-star">*</span></label>
                                <?php echo $this->Form->input('username', array('disabled','class' => 'form-control', "placeholder" => "Username", 'label' => false)); ?>
                        </div>
                        <div class="form-group col-sm-4 ">
                            <label for="name" class="control-label">Name<span class="required-star">*</span></label>
                                <?php echo $this->Form->input('name', array('class' => 'form-control', "placeholder" => "Name", 'label' => false,"maxlength" => 250)); ?>
                        </div>
                        <div class="form-group col-sm-4 ">
                            <label for="phone_number" class="control-label">Phone Number<span class="required-star">*</span></label>
                                <?php echo $this->Form->input('phone_number', array('class' => 'form-control', "placeholder" => "Phone Number", 'label' => false)); ?>
                        </div>
                        <div class="form-group col-sm-4 ">
                            <label for="email" class="control-label">Email<span class="required-star">*</span></label>
                                <?php echo $this->Form->input('email', array('disabled', 'class' => 'form-control', 'label' => false, "type" => "email")); ?>
                        </div>
                        <div class="form-group col-sm-4 ">
                            <label for="image" class="control-label">Upload profile picture</label>
							<div class="input text">
                                <input type="button" class="btn btn-default choose_file" id="choose_file" value="Choose file">
                                <input type="hidden" id="cropped_image" value="" name="image">
								</div>
                        </div>
                        <div class="form-group col-sm-4 ">
                            <label for="image" class="control-label">KYC Status</label>
                            <div class="input text">
                                <?php

                                        $checked1 = '';
                                        $checked2 = '';
                                        if($kyc_status == 'Verified'){

                                        ?>

                                            Verified
                                            <input type="checkbox" checked disabled>
                                            Unverified
                                            <input type="checkbox" disabled >
                                        <?php }
                                        else if($kyc_status == 'Unverified'){ ?>
                                            Verified
                                            <input type="checkbox" disabled>
                                            Unverified
                                            <input type="checkbox" checked disabled >
                                        <?php }else{ ?>
                                            Verified
                                            <input type="checkbox" disabled>
                                            Unverified
                                            <input type="checkbox" checked disabled >
                                        <?php } ?>
                                </div>
                        </div>
                        <?php if ($user->image) { ?>
                            <div class="form-group col-sm-12 ">
                                <label for="pic" class="control-label">Profile picture</label>
								<div class="input text">
                                    <?php echo $this->Html->image("/uploads/user/$user->image", ['alt' => 'userpic', "class" => "img-responsive img-thumbnail", "width" => "100", "height" => "100", "id" => "cropped_preview"]); ?>
									</div>
                            </div>
                        <?php } else { ?>
                            <div class="form-group col-sm-12">
                                <label for="pic" class="control-label">Profile picture</label>
								<div class="input text">
                                    <?php echo $this->Html->image("/img/user.png", ["class" => "img-responsive img-thumbnail", "width" => "100", "height" => "100", "id" => "cropped_preview"]); ?>
									</div>
                            </div>
                        <?php } ?>
                    </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary pull-right">Update Profile</button>

                    </div>
                    <!-- /.box-footer -->
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- The Modal -->
<div class="modal fade" id="crop_modal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Crop Image</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body" style="margin-left: auto; margin-right: auto;">
                <div class="image-editor">
                    <input type="file" class="cropit-image-input" style="display: none;">
                    <div class="cropit-preview"></div>
                    <div class="image-size-label" style="margin-top: 35px;">
                        Resize image
                    </div>
                    <input type="range" class="cropit-image-zoom-input">
                </div>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button class="btn btn-default choose_file" type="button" style="float: right;">Select Image</button>
                <button class="btn btn-success export" type="button">Crop</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<script>

    $(document).ready(function () {
        $(document).on('click', '.choose_file', function () {
            $(".cropit-image-input").trigger("click");
        });

        $(document).on('change', '.cropit-image-input', function (e) {
            if (e.target.files) {
                $("#crop_modal").modal("show");
            }
        });

    });

    $(function () {
        $('.image-editor').cropit({
            exportZoom: 1.25,
            imageBackground: true,
            imageBackgroundBorderWidth: 20,
        });

        $('.export').click(function () {
            var imageData = $('.image-editor').cropit('export');
            $("#cropped_image").val(imageData);
            $("#cropped_preview").attr("src", imageData);
            $("#crop_modal").modal("hide");
        });
    });
</script>

<script>
    $("#profile-form").validate({
        rules: {
            username: {
                required: true,
            },
            name: {
                required: true,
            },
            email: {
                required: true,
                email: true
            },
            phone_number: {
                required: true,
                number: true,
                minlength: 8,
                maxlength:12
            },
        },
    });
</script>
