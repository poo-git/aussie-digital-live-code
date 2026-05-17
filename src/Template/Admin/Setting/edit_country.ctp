<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Update Country</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Update Country</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Edit Country</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($country, ['url' => '', "id" => "country-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
						<div class="row">
						<div class="col-sm-4">
                        <div class="form-group has-feedback">
                            <label for="name" class="control-label">Name<span class="required-star">*</span></label>
                            <div class="colsm">
                                <?php echo $this->Form->input('name', array('type' => 'text', 'class' => 'form-control', "placeholder" => "Name", 'label' => false)); ?>
                            </div>
                        </div>
                        </div>
						<div class="col-sm-12">
						<div class="box-footer text-right">
                        <button type="submit" class="btn btn-info">Update Country</button>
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

        $("#country-form").validate({
            ignore: [],
            rules: {
                name: {
                    required: true,
                },
            },
        });

    });
</script>
