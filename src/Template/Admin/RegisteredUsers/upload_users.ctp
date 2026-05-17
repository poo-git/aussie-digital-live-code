<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Upload Pre Sale Users</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">upload-pre-sale-users</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Upload Pre Sale Users</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create("upload-users", ['url' => '', "id" => "upload-users-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
                        <!--<form class="form-horizontal">-->
                        <div class="form-group">
                            <label for="image" class="col-sm-4 control-label">Upload CSV File</label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('csv_file', array('class' => 'form-control col-md-7 col-xs-12', 'label' => false, "type" => "file")); ?>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Upload</button>
                        <a href="/admin/download-csv" class="btn btn-default pull-left">Dummy CSV</a>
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
        $("#upload-users-form").validate({
            rules: {
                csv_file: {
                    required: true,
                    extension: "csv",
                },
            },
        });

    });
</script>    