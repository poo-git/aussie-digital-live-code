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
						<div class="row">
                        <div class="form-group col-sm-4 has-feedback">
                            <label for="level_1" class="control-label">Level 1</label>
                                <?php echo $this->Form->input('level_1', array('class' => 'form-control', "placeholder" => "Level 1 percentage", 'label' => false)); ?>
                        </div>
                        <div class="form-group col-sm-4 has-feedback">
                            <label for="level_2" class="control-label">Level 2</label>
                                <?php echo $this->Form->input('level_2', array('class' => 'form-control', "placeholder" => "Level 2 percentage", 'label' => false)); ?>
                        </div>
                        <div class="form-group col-sm-4 has-feedback">
                            <label for="level_3" class=" control-label">Level 3</label>
                                <?php echo $this->Form->input('level_3', array('class' => 'form-control', "placeholder" => "Level 3 percentage", 'label' => false)); ?>      
                        </div>
						<div class="col-md-12">
						<div class="box-footer text-right">
                        <button type="submit" class="btn btn-info">Update</button>
                    </div>
						</div>
                    </div>
                    <!-- /.box-body -->
                    
                    <!-- /.box-footer -->
                    </form>
                </div>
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
