<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>


<div class="content-wrapper">
    <section class="content-header">
        <h1>
            ICO Transactions
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/admin"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">ICO Transactions</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-primary">
            <div class="box-body">
                <form id="filter" action="<?php echo $this->Url->build(['controller' => 'Transaction', 'action' => 'fetchTransactions']); ?>">
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-xs-12">
                            <div class="input text">
                                <input type="text" name="user[name]" placeholder="Name, Username, Email ID" class="form-control has-feedback-left" id="user">
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-2 col-xs-12">
                            <div class="input text">
                                <input type="text" name="from_date" placeholder="From Date" class="form-control  has-feedback-left" id="from_date">
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-2 col-xs-12">
                            <div class="input text">
                                <input type="text" name="to_date" placeholder="To Date" class="form-control has-feedback-left" id="to_date">
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-2 col-xs-12">
                            <div class="input text">
                                <select name = "status" class = "form-control">
                                    <option value = "">--Select Status--</option>
                                    <option value = "pending">Pending</option>
                                    <option value = "confirmed">Confirmed</option>
                                    <option value = "cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <!-- <div class="col-md-2 col-sm-2 col-xs-12">
                            <div class="input text">
                                <select name = "token_type" class = "form-control">
                                    <option value = "">--Select Token Type--</option>
                                    <option value = "tokens">AUD</option>
                                    <option value = "extra_audb">AUDE</option>
                                    <option value = "extra_aude">AUDB</option>
                                </select>
                            </div>
                        </div> -->

                        <div class="col-md-1 col-sm-1 col-xs-12">
                            <button type="submit" class="btn btn-success">Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of ICO Transactions</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">

                <?php echo $this->Flash->render() ?>
                <div class="my-tables clearfix" style="overflow-x:auto;">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>&nbsp;</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Currency</th>
                                <!-- <th>Token</th> -->
                                <th>Amount</th>
                                <th>Transaction ID</th>
                                <th>Created At</th>
                                <th>AUD Tokens</th>
                                <th>AUDE Tokens</th>
                                <th>AUDB Tokens</th>
                                <th>Status Text</th>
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

        $("#from_date").datepicker().on('changeDate', function (selected) {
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
            ajax: "<?php echo $this->Url->build(['controller' => 'Transaction', 'action' => 'fetchTransactions']); ?>",
            "columns": [
                {data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "user.name"},
                {"data": "user.email"},
                {"data": "currency"},
                // {
                //     data: "tokens",
                //     sortable: true
                // },
                {"data": "amount"},
                {"data": "txn_id"},
                {
                    data: "created",
                    render: function (data, type, row) {
                        console.log("vibhor "+data);
                        var date = new Date(data);
                        return date.toGMTString();
                    }
                },
                {
                    data: "tokens",
                    sortable: true
                },
                
                {
                    data: "extra_aude",
                    sortable: true
                },
                {
                    data: "extra_audb",
                    sortable: true
                },
                {
                    data: "status_text",
                    sortable: true
                },
                {
                    data: "status",
                    className: 'editable',
                    render: function (data, type, full, meta) {
                        var return_h;

                        if (full['status'] == "pending") {
                            return_h = '<span class="badge badge-primary">Pending</span>';
                        }

                        if (full['status'] == "confirmed") {
                            return_h = '<span class="badge badge-success">Confirmed</span>';
                        }

                        if (full['status'] == "cancelled") {
                            return_h = '<span class="badge badge-danger">Cancelled</span>';
                        }

                        return return_h;
                    }
                },
                {
                    data: null,
                    render: function (data, type, full, meta) {
                        return "<a href='<?php echo $this->Url->build('/admin/edit-transaction'); ?>/" + full['id'] + "' title='Edit' class='btn btn-info btn-sm'><i class='fa fa-pencil'></i></a>"
                    },
                    sortable: false
                },
            ]
        });

        $("form").on("submit", function (e) {
            e.preventDefault();
            var _newUrl = $(this).attr("action");
            _newUrl = _newUrl + "?" + $(this).serialize();
            t.ajax.url(_newUrl).load();
        })

    })

</script>
