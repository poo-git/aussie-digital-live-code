<style>
    #list ul li {
        list-style-type: none;
        display: inline-block;
        padding-right: 10px;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            User
            <small>Superdrop Report</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li>Users</li>
            <li class="active">Superdrop report</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="box box-info">
            <div class="box-header">
                <h3 class="box-title">Superdrop Report</h3>

            </div>

            <span id="flash_msg"><?php echo $this->Flash->render() ?></span>

            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <div class="my-tables clearfix">
                            <table id="list" class="table table-bordered table-striped">
                                <thead>
                                <tr>

                                    <th>S.No</th>
                                    <th>Token Type</th>
                                    <th>Number of tokens</th>
                                    <th>Date</th>

                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                if (count($records)){
                                    foreach ($records as $key => $value){
                                        ?>
                                        <tr>
                                            <td><?=$key+1; ?></td>
                                            <td>AUD</td>
                                            <td><?=$value['token'] ?></td>
                                            <td><?=$value['created_at']; ?></td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
