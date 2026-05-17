<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Burn Token
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Burn Token</li>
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
                        <h3 class="box-title">Burn Token</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                    <?php echo $this->Flash->render() ?>
                    <?php echo $this->Form->create('send-burn-token', ['url' => ['action' => 'burn-token'], "id" => "burn-token-form", "class" => "form-horizontal"]); ?>
                    <!--<form class="form-horizontal">-->
					<div class="row">
						<div class="col-sm-4">
                        <div class="form-group">
                            <label for="new_password" class="col-sm-12 control-label">Token Type<span class="required-star">*</span></label>                           
                            <select name="token_type" id="token_type" class="form-control">
                        <option value="aud">AUD</option>
                        <option value="aude">AUDE</option>
                        <option value="audb">AUDB</option>
                    </select>
                            </div>
                        </div>
						 <div class="col-sm-4">
                        <div class="form-group">
                            <label for="confirm_password" class="col-sm-12 control-label">Number of Tokens<span class="required-star">*</span></label>
                                <input type="text" class="form-control" id="number_of_token" placeholder="Number of Tokens" name="number_of_token">
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button  id = "submit" class="btn btn-info pull-right">Submit</button>
                    </div>
                    <!-- /.box-footer -->
                    </form>
					</div>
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
    
    $('#submit').click(function(){

        if (confirm("Are you sure to burn the token ?") == true) {
            $('#burn-token-form').submit();
        } else {
            return false;
        }

    });

    $("#burn-token-form").validate({
        rules: {
           
            token_type: {
                required: true,
            },
            number_of_token: {
                required: true,
                digits: true
               
            },
        },
    });
</script>


