<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>


<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Purchase Commision
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/admin"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Purchase Commision</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-primary">
            <div class="box-body">
                <form id="filter" action="<?php echo $this->Url->build(['controller' => 'Transaction', 'action' => 'fetchpurchaseCommision']); ?>">
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-xs-12">
                            <div class="input text">
                                <input type="text" name="user[name]" placeholder="Email ID" class="form-control has-feedback-left" id="user">
                            </div>
                        </div>

                        <!-- <div class="col-md-2 col-sm-2 col-xs-12">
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
                        </div> -->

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

                <form id="filter" action="<?php echo $this->Url->build(['controller' => 'Transaction', 'action' => 'fetchpurchaseCommision']); ?>">
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-xs-12">
                            <div class="input text">
                                <input type="hidden" name="user[name]" value = "export">
                            </div>
                        </div>
                        <div class="col-md-1 col-sm-1 col-xs-12">
                            <button type="submit" class="btn btn-success">Export</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Purchase Commission</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

                <?php echo $this->Flash->render() ?>
                <div class="my-tables clearfix" style="overflow-x:auto;">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Username</th>
                                <!-- <th>Token</th> -->
                                <th>Amount</th>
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
            ajax: "<?php echo $this->Url->build(['controller' => 'Transaction', 'action' => 'fetchpurchaseCommision']); ?>",
            "columns": [
             
                {"data": "name"},
                {"data": "email"},
                {"data": "username"},
                // {
                //     data: "tokens",
                //     sortable: true
                // },
                {"data": "commision"},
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
