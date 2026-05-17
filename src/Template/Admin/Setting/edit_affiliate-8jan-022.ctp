<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Update Affiliate</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Update Affiliate</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Edit Affiliate</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Form->create($affiliate, ['`url' => '', "id" => "affiliate-form", "class" => "form-horizontal"]); ?>
                        <div class="form-group has-feedback">
                            <label for="level_1" class="col-sm-4 control-label">Level 1</label>
                            <div class="col-sm-2">
                                <?php echo $this->Form->input('level_1', array('class' => 'form-control', "placeholder" => "Level 1 percentage", 'label' => false)); ?>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="level_2" class="col-sm-4 control-label">Level 2</label>
                            <div class="col-sm-2">
                                <?php echo $this->Form->input('level_2', array('class' => 'form-control', "placeholder" => "Level 2 percentage", 'label' => false)); ?>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="level_3" class="col-sm-4 control-label">Level 3</label>
                            <div class="col-sm-2">
                                <?php echo $this->Form->input('level_3', array('class' => 'form-control', "placeholder" => "Level 3 percentage", 'label' => false)); ?>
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

    </section>
</div>

<script>

    $(document).ready(function () {

        $("#affiliate-form").validate({
            rules: {
                level_1: {
                    required: true,
                },
                level_2: {
                    required: true,
                },
                level_3: {
                    required: true,
                },
            },
        });
    });
</script>
