<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Countries
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Countries</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Countries</h3>
                <span class="pull-right">
                    <?php
                    echo $this->Html->link(
                            'Add Country', '/admin/create-country', ['escape' => false, "class" => "btn btn-success"]
                    );
                    ?>
                </span>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">
                <?php echo $this->Flash->render() ?>
                <span id="flash_msg"></span>
                <div class="my-tables clearfix">
                <table id="list" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tfoot>
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Action</th>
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
        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Setting', 'action' => 'fetchCountries']); ?>",
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "name",sortable: true},
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return "<a href = '<?php echo $this->Url->build('/admin/edit-country'); ?>/" + row['id'] + "' title='Edit' class = 'btn btn-info btn-sm'><i class = 'fa fa-pencil'></i></a>&nbsp; <a href = 'javaScript:void(0);' title='Delete' class = 'btn btn-danger btn-sm delete-btn' data-index='" + row['id'] + "'><i class = 'fa fa-trash'></i></a>";
                    }
                },
            ]
        });

        $(document.body).on("click", ".delete-btn", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Destroy Country?",
                message: "Do you want to delete the country? This cannot be undone.",
                buttons: {
                    cancel: {
                        label: '<i class="fa fa-times"></i> Cancel'
                    },
                    confirm: {
                        label: '<i class="fa fa-check"></i> Confirm'
                    }
                },
                callback: function (result) {
                    if (result) {
                        $.ajax({
                            url: '<?php echo $this->Url->build('/admin/delete-country') ?>/' + current_index,
                            dataType: 'json',
                            type: 'post',
                            success: function (response) {
                                if (response.status) {
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Country deleted successfully</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                }
                                t.draw();
                            }
                        });
                    }
                }
            });
        });

    })
</script>
