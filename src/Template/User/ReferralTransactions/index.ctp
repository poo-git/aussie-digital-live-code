<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Referral Commissions Transactions
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/user"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Referral Commissions Transactions</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Referral Commissions Transactions</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">

                <?php echo $this->Flash->render() ?>
                <div class="my-tables clearfix">
                <table id="list" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>&nbsp;</th>
                            <th>Sponsor Name</th>
                            <th>Transaction ID</th>
                            <th>Created At</th>
                            <th>Number Of Tokens</th>
                            <th>Status of Transaction</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                </table>
                    </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>

</div>

<script>

    $(function () {

        $("#from_date").datepicker().on('changeDate', function(selected){
             var minDate = new Date(selected.date.valueOf());
                $('#to_date').val('');
                $('#to_date').datepicker('setStartDate', minDate);
        });

        $("#to_date").datepicker();

        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'ReferralTransactions', 'action' => 'fetchTransactions']); ?>",
            "columns": [
                {   data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    "data": "transaction.user.name",
                    sortable : false
                },
                { "data": "txn_id" },
                {
                    data: "created" ,
                    render: function ( data, type, row ) {
                        var date = new Date(data);
                        return date.toDateString();
                    }
                },
                { "data": "tokens" },
                {
                    "data": "status",
                    render:  function(data, type, full, meta){
                        var return_h;

                        if(full['status'] == "pending"){
                            return_h = '<span class="badge badge-warning">Pending</span>';
                        }

                        if (full['status'] == "generated") {
                            return_h = '<span class="badge badge-success">Generated</span>';
                        }

                        if(full['status'] == "cancelled") {
                            return_h = '<span class="badge badge-danger">Cancelled</span>';
                        }

                        return return_h;
                    }
                },
                {
                    data : null,
                    render : function(data, type, full , meta){
                         var return_h;

                         if(full['txn_id'] && full['status'] == "generated"){
                            return_h = '<a target="_blank" class="btn btn-success btn-sm" href="<?php echo Configure::read('Web3.claim_txn_url') ?>'+full['txn_id']+'">Check Status</a>';
                         } else {
                            return_h = '<a class="btn btn-warning btn-sm" href="<?php echo $this->Url->build('/user/claim-comission') ?>/'+full['id']+'">Claim Commission</a>';
                         }

                         return return_h;
                    }
                }
            ],
            fnDrawCallback: function (settings) {
                if (settings.fnRecordsDisplay() == 0) {
                    const api = new $.fn.dataTable.Api(settings);
                    const pageCount = api.page.info().pages;

                    const wrapper = $('#' + settings.sTableId).closest('.dataTables_wrapper');
                    const pagination = wrapper.find('.dataTables_paginate');
                    const info = wrapper.find('.dataTables_info');
                    const length = wrapper.find('.dataTables_length');

                    pagination.toggle(pageCount > 0);
                    info.toggle(pageCount > 0);
                    length.toggle(pageCount > 0);
                }
            }
        });

        $("form").on("submit",function(e){
            e.preventDefault();
            var _newUrl = $(this).attr("action");
            _newUrl = _newUrl +"?"+ $(this).serialize();
            t.ajax.url( _newUrl  ).load();
        })

    })

</script>
