<?php
    use Cake\View\Helper\HtmlHelper;
    use Cake\View\Helper\FormHelper;
    use Cake\View\Helper\UrlHelper;
?>
<style>
    .input-icon {
  position: relative;
}

.input-icon > i {
  position: absolute;
  display: block;
  transform: translate(0, -50%);
  top: 13%;
  pointer-events: none;
  width: 25px;
  text-align: center;
	font-style: normal;
}

.new-doll {
  padding-left: 25px;
	padding-right: 0;
}

.input-icon-right > i {
  right: 0;
}

.input-icon-right  > input {
  padding-left: 0;
  padding-right: 25px;
  text-align: right;
}
    </style>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Stake Limits</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Stake Limits</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
<!--                        <h3 class="box-title">Stake Limits</h3>-->
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render(); ?>
                        <?php echo $this->Form->create('', ['`url' => '', "id" => "stake-limit-form", "class" => "form-horizontal"]); ?>
                            <div class="form-group has-feedback">
                                <label for="min_stake_limit" class="col-sm-4 control-label">Minimum Stake Limit</label>
                                <div class="col-sm-2 input-icon">
                               <?php echo $this->Form->input('min_stake_limit', array('class' => 'form-control new-doll', "placeholder" => "Minimum Stake Limit", 'label' => false, 'value' => $minStakeLimit)); ?>
                               <i>$</i>   <small><i class="fa fa-info-circle"></i></i><i> Minimum stake limit is the number of minimum tokens that a user can put on stake.</i></small>
                                </div>
                            </div>
                            <div class="form-group has-feedback">
                                <label for="max_stake_limit" class="col-sm-4 control-label">Maximum Stake Limit</label>
                                <div class="col-sm-2 input-icon">
                                 <?php echo $this->Form->input('max_stake_limit', array('class' => 'form-control new-doll', "placeholder" => "Maximum Stake Limit", 'label' => false, 'value' => $maxStakeLimit)); ?>
                                 <i>$</i> <small><i class="fa fa-info-circle"></i></i><i> Maximum stake limit is the number of maximum tokens that a user can put on stake. 0 means that the no maximum limit will be applicable.</i></small>
                                </div>
                            </div>
                            <div class="form-group has-feedback">
                                <div class="col-sm-2">
                                    <button type="submit" class="btn btn-info pull-right">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                    </div>
                </div>
            </div>
        </div>
        <?php
        if(!empty($stakeConfiguration)){
            $data = json_decode($stakeConfiguration->setting_value);
        }else{
            $data = array();
        }

        ?>
        <div class="container">
        <div class="row">
            <div class="bxx_">
                <div class="box box-primary">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build(["controller" => "Setting", "action" => 'stakeConfiguration']), "id" => "stake-amount-percentage", "class" => "form-horizontal"]); ?>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="min_stake_limit" class="control-label">AUD Percentage</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('aud_percentage', array('class' => 'form-control', "placeholder" => "AUD Percentage", 'label' => false, 'value' => isset($data->aud_percentage) ? $data->aud_percentage : '' )); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="min_stake_limit" class="control-label">AUD Amount</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('aud_amount', array('class' => 'form-control', "placeholder" => "AUD Amount", 'label' => false, 'value' => isset($data->aud_amount) ? $data->aud_amount : '')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="min_stake_limit" class="control-label">AUDE Percentage</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('aude_percentage', array('class' => 'form-control', "placeholder" => "AUDE Percentage", 'label' => false, 'value' => isset($data->aude_percentage) ? $data->aude_percentage : '' )); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="min_stake_limit" class="control-label">AUDE Amount</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('aude_amount', array('class' => 'form-control', "placeholder" => "AUDE Amount", 'label' => false, 'value' => isset($data->aude_amount) ? $data->aude_amount : '')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="min_stake_limit" class="control-label">AUDB Percentage</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('audb_percentage', array('class' => 'form-control', "placeholder" => "AUDB Percentage", 'label' => false, 'value' => isset($data->audb_percentage) ? $data->audb_percentage : '' )); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="min_stake_limit" class="control-label">AUDB Amount</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('audb_amount', array('class' => 'form-control', "placeholder" => "AUDB Amount", 'label' => false, 'value' => isset($data->audb_amount) ? $data->audb_amount : '')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="min_stake_limit" class="control-label">DGR Percentage</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('dgp_percentage', array('class' => 'form-control', "placeholder" => "DGR Percentage", 'label' => false, 'value' => isset($data->dgp_percentage) ? $data->dgp_percentage : '')); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="min_stake_limit" class="control-label">DGR Amount</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('dgp_amount', array('class' => 'form-control', "placeholder" => "DGR Amount", 'label' => false, 'value' => isset($data->dgp_amount) ? $data->dgp_amount : '')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="">
                        <div class="row">
                            <label for="min_stake_limit" class="col-sm-2 control-label">DGR Percentage</label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('dgr_percentage', array('class' => 'form-control', "placeholder" => "DGR Percentage", 'label' => false, 'value' => isset($data->dgr_percentage) ? $data->dgr_percentage : '')); ?>
                            </div>
                            <label for="min_stake_limit" class="col-sm-2 control-label">DGR Amount</label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('dgr_amount', array('class' => 'form-control', "placeholder" => "DGR Amount", 'label' => false, 'value' => isset($data->dgr_amount) ? $data->dgr_amount : '')); ?>
                            </div>
                        </div>
                    </div>
                    <br/>
                    <div class="">
                        <div class="row">
                            <label for="min_stake_limit" class="col-sm-2 control-label">MOQ Percentage</label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('moq_percentage', array('class' => 'form-control', "placeholder" => "MOQ Percentage", 'label' => false, 'value' => isset($data->moq_percentage) ? $data->moq_percentage : '')); ?>
                            </div>
                            <label for="min_stake_limit" class="col-sm-2 control-label">MOQ Amount</label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('moq_amount', array('class' => 'form-control', "placeholder" => "MOQ Amount", 'label' => false, 'value' => isset($data->moq_amount) ? $data->moq_amount : '')); ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group has-feedback text-center mt-20">

                            <button type="submit" class="btn btn-info">Save</button>

                    </div>

                </div>
            </div>
        </div>
        </div>
    </section>
</div>
<script>
    $(document).ready(function () {
        $.validator.addMethod("greaterThan",
            function (value, element, param) {
                var $otherElement = $(param);
                return parseInt(value, 10) > parseInt($otherElement.val(), 10);
            },'This should be greater then Minimum Stake Limit.');

        $.validator.addMethod('ge', function(value, element, param) {

            return this.optional(element) || value >= $(param).val();
        }, 'This should be greater then Minimum Stake Limit Or Leave it blank.');

        $("#stake-limit-form").validate({
            rules: {
                min_stake_limit: {
                    required: true,
                    number: true,
                },
                max_stake_limit: {
                    required: false,
                    number: true,
                    greaterThan: "#min-stake-limit"
                }
            },
        });

    });
</script>
<script>

</script>


<style>
    .bxx_{width:100%}
    .bxx_ .box-primary{padding: 15px;}
    .mt-20{margin-top:20px}
</style>
