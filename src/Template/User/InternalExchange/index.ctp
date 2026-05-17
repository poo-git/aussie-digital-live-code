<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Internal Exchange
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="#"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Internal Exchange</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">Internal Exchange</h3>
                <br>
                <small>
                    <i>
                        You may transfer your AUDCoin and DIGICoin from here. Just select the token, quantity , from wallet address and to wallet address and hit the transfer button.
                    </i>
                </small>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

                <?php echo $this->Flash->render() ?>

                <div class="row">

                    <!-- Mint Tokens -->
                    <div class="col-sm-6 col-md-4 col-lg-3 mt-4">
                        <div class="card bg-light mb-3">
                            <div class="card-header">
                                Transfer Tokens <i class="fa fa-refresh fa-spin tranfer-spinner" style="font-size:24px;float:right;display: none;"></i>
                            </div>

                          <div class="card-body">
                                <?php echo $this->Form->create($transaction, ['url' => '', "id" => "transfer", "class" => "form-horizontal", "enctype" => "multipart/form-data" , "novalidate"]); ?>

                                    <div class="form-group">
                                        <select id="token" name="token" class="form-control">
                                            <option value="">--Select Token To be Transferred--</option>
                                            <option value="AUD">AUD</option>
                                            <option value="DIGI">DIGI</option>
                                        </select>

                                        <?php if ($this->Form->isFieldError('token')) { ?>
		                                    <label id="token-error" class="error" for="token">
		                                        <?php  echo $this->Form->error('token'); ?>
		                                    </label>
		                                <?php } ?>

                                    </div>

                                    <div class="form-group">
                                    	<?php echo $this->Form->input('amount', array('class' => 'form-control', "placeholder" => "Number of tokens to be transferred", 'label' => false)); ?>
                                    </div>

                                    <div class="form-group">
                                    	<?php echo $this->Form->input('from_address', array('class' => 'form-control', "placeholder" => "Token Holder Ethereum Wallet", 'label' => false)); ?>
                                    </div>

                                    <div class="form-group">
                                    	<?php echo $this->Form->input('to_address', array('class' => 'form-control', "placeholder" => "Destination Ethereum Wallet", 'label' => false)); ?>
                                    </div>

                                    <button type="submit" class="btn btn-success">Transfer</button>

                                </form>

                          </div>
                        </div>
                    </div>
                    <!-- Mint Tokens -->


                    <!-- Latest transactions created -->
                    <div class="col-sm-6 col-md-4 col-lg-9 mt-4">
                    	<div class="card bg-info text-white mb-3">
                            <div class="card-header">
                                Latest Transactions
                            </div>

                          <div class="card-body">
                                <!-- show the table here and list all the transfers for the current user here -->
                                <table id="transactions-list" class="table table-striped table-bordered" style="width:100%">
							        <thead>
							            <tr>
				                            <th>&nbsp;</th>
				                            <th>User Name</th>
				                            <th>Currency</th>
				                            <th>Amount</th>
				                            <th>Transaction ID</th>
				                            <th>Created At</th>
				                            <th>Number Of Tokens</th>
				                            <th>Status Text</th>
				                            <th>Status of Transaction</th>
				                        </tr>
							        </thead>
							    </table>
                                <!-- show the table here and list all the transfers for the current user here -->
                          </div>
                        </div>
                    </div>
                    <!-- Latest transactions created -->
                </div>

            </div>
            <!-- /.box-body -->
        </div>
    </section>

</div>

<script>
    $(document).ready(function () {

        /*$("#transfer").validate({
            rules : {
                token : {
                    required : true
                },
                value : {
                    required : true,
                    number : true,
                    min : 1
                },
                from_address : {
                    required : true
                },
                to_address : {
                    required : true
                },
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "token") {
                    $("#token").addClass("error");
                    $("select#token").after(error);
                }
                if (element.attr("name") == "amount") {
                    $("input[name='amount']").addClass("error");
                    $("input[name='amount']").after(error);
                }
                if (element.attr("name") == "from_address") {
                    $("input[name='from_address']").addClass("error");
                    $("input[name='from_address']").after(error);
                }
                if (element.attr("name") == "to_address") {
                    $("input[name='to_address']").addClass("error");
                    $("input[name='to_address']").after(error);
                }
            }
        });
    });*/

	var t = $('#transactions-list').DataTable({
        lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
        searching: false,
        processing: true,
        serverSide: true,
        ajax: "<?php echo $this->Url->build(['controller' => 'Transaction', 'action' => 'fetchTransactions']); ?>",
        "columns": [
            {   data: null,
                sortable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { "data": "user.name" },
            { "data": "currency" },
            { "data": "amount" },
            { "data": "txn_id" },
            {
                data: "created" ,
                render: function ( data, type, row ) {
                    var date = new Date(data);
                    return date.toDateString();
                }
            },
            {
                data: "tokens",
                sortable : true
            },
            {
                data: "status_text",
                sortable : true
            },
            {
                data : "status",
                render:  function(data, type, full, meta){
                    var return_h;

                    if(full['status'] == "pending"){
                        return_h = '<span class="badge badge-primary">Pending</span>';
                    }

                    if (full['status'] == "confirmed") {
                        return_h = '<span class="badge badge-success">Confirmed</span>';
                    }

                    if(full['status'] == "cancelled") {
                        return_h = '<span class="badge badge-danger">Cancelled</span>';
                    }

                    return return_h;
                }
            }
        ]
    });
</script>
