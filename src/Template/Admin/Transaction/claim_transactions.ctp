<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            ICO Claimed Transactions
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/admin"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">ICO Claimed</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of ICO Claimed Transactions</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">

                <?php echo $this->Flash->render() ?>
                <div class="my-tables clearfix">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>&nbsp;</th>
                                <th>User Name</th>
                                <th>Txn_id</th>
                                <th>Tokens</th>
                                <th>Address</th>
                                <th>Created At</th>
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
        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Transaction', 'action' => 'fetchClaimTransactions']); ?>",
            "columns": [
                {data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "user.name"},
                {"data": "txn_id"},
                {"data": "tokens"},
                {"data": "address"},
                {
                    data: "created",
                    render: function (data, type, row) {
                        var date = new Date(data);
                        return date.toDateString();
                    }
                },
            ]
        });

    })

</script>
