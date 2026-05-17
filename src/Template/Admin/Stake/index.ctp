<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            My wallet
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="#"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">My wallet</li>
        </ol>
    </section>
    <section class="content">
        <div class="card">
            <!-- /.box-header -->
            <div class="card-body">
                <div class="clearfix" style="margin-top: 30px;"></div>
                <div class="row">
                    <div class="col-sm-4 text-center">
                        <label><b> AUD Stake </b></label>
                        <h5><span><?php echo $stake_balance;?></span></h5>
                    </div>

                    <!-- <div class="col-sm-4 text-center">
                        <label><b> DGP Stake </b></label>
                        <h5><span>5,797,827,713</span></h5>
                    </div>
                    <div class="col-sm-4 text-center">
                        <label><b> DGR Stake </b></label>
                        <h5><span>5,797,827,713</span></h5>
                    </div> -->

                </div>
            </div>
            <!-- /.box-body -->
        </div>

        <div class="box box-info">
            <div class="box-header text-center">
                <h3 class="box-title">Staking Record</h3>
            </div>
            <!-- /.box-header -->
            <div class="my-tables clearfix">
            <div class="box-body">
                <table id="adminlist" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Username</th>
                            <th>Start Date</th>
                            <th>Staked Tokens</th>
                            <th>Duration</th>
                            <th>Maturity Date</th>
                            <th>Current Value</th>
                            <th>Maturity Value</th>
                            <th>Maturity Intrest</th>
                            <th>Status</th>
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
        $('#adminlist').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'adminStakeHistory']); ?>",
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

    })
</script>
