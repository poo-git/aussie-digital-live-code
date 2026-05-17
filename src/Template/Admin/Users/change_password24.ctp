

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Change Password
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">change password</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Change Password</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                    <?php echo $this->Flash->render() ?>
                    <?php echo $this->Form->create('reset-password', ['url' => ['action' => 'change-password'], "id" => "update-password-form", "class" => "form-horizontal"]); ?>
                    <!--<form class="form-horizontal">-->
                        <div class="form-group">
                            <label for="old_password" class="col-sm-4 control-label">Old Password<span class="required-star">*</span></label>

                            <div class="col-sm-4">
                                <input type="password" class="form-control" id="old_password" placeholder="Old Password" name="old_password">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="new_password" class="col-sm-4 control-label">New Password<span class="required-star">*</span></label>

                            <div class="col-sm-4">
                                <input type="password" class="form-control" id="new_password" placeholder="New Password" name="new_password">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password" class="col-sm-4 control-label">Confirm Password<span class="required-star">*</span></label>

                            <div class="col-sm-4">
                                <input type="password" class="form-control" id="confirm_password" placeholder="Confirm Password" name="confirm_password">
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Update</button>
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

<script>
    $("#update-password-form").validate({
        rules: {
            old_password: {
                required: true,
            },
            new_password: {
                required: true,
            },
            confirm_password: {
                required: true,
                equalTo: "#new_password",
            },
        },
        messages: {
            confirm_password: {
                equalTo: "Confirm password does not match."
            },
        }
    });
</script>


