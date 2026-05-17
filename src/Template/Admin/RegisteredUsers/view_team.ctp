<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Team(Your referrals)
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/user"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Team</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of your referrals</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

                <?php echo $this->Flash->render() ?>

                <input type="hidden" value="1">

                <ul class="nav nav-tabs">
                    <li class="nav-item" data-level='1'><a class="nav-link active" data-toggle="tab" href="#home">Level 1</a></li>
                    <li class="nav-item" data-level='2'><a class="nav-link" data-toggle="tab"  href="#menu1">Level 2</a></li>
                    <li class="nav-item" data-level='3'><a class="nav-link" data-toggle="tab" href="#menu2">Level 3</a></li>
                </ul>

                
                <div class="my-tables clearfix treferral">
                <table id="list" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>&nbsp;S.No.</th>
                            <th>Username</th>
                            <th>Sponsor Username</th>
                            <th>Level</th>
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
            ajax: {
                url : "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'fetchTeam']); ?>",
                data : function ( d ) {
                    d.level = $('input[type="hidden"]').val();
                }
            },
            "columns": [
                {   "data": null,
                    sortable : false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { "data": "username" ,sortable : false},
                { "data": "sponsor_name",sortable : false },
                {
                    "data": null,sortable : true,
                    render : function(){
                        return  $('input[type="hidden"]').val();
                    }
                },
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

        $(".nav-item").on("click", function(){
            $('input[type="hidden"]').val($(this).attr("data-level"));
            t.draw();
        })
    });
</script>
