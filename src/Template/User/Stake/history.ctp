<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Staking History
        </h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="/user/stake"><i class="fa fa-dashboard"></i> Stake</a></li>
            <li class="active">Staking History</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-info">
            <div class="box-header">
                <h3 class="box-title">List of Staking History</h3>
            </div>
            <!-- /.box-header -->
            <div class="my-tables clearfix">
            <div class="box-body">
                <table id="list" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No.</th>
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

                    <tfoot>
                        <tr>
                            <th>S.No.</th>
                            <th>Start Date</th>
                            <th>Staked Tokens</th>
                            <th>Duration</th>
                            <th>Maturity Date</th>
                            <th>Current Value</th>
                            <th>Maturity Value</th>
                            <th>Maturity Intrest</th>
                            <th>Status</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>

</div>

<script>
    $(function () {
        $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'historyLoad']); ?>",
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