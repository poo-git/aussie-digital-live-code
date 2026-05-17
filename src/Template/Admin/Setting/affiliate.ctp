<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Affiliate Setting</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Affiliate Setting</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Affiliate Setting</h3>
                        <span style="float: right;">
                            <a href="/admin/setting/edit-affiliate" class="btn btn-info">Edit</a>                </span>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
							<div class="table-responsive">
                                <?php echo $this->Flash->render() ?>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Level</th>
                                            <th>Percentage(%)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Level 1</td>
                                            <td><?php echo $affiliate ? $affiliate->level_1."%" : "0%"; ?></td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Level 2</td>
                                            <td><?php echo $affiliate ? $affiliate->level_2."%" : "0%"; ?></td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Level 3</td>
                                            <td><?php echo $affiliate ? $affiliate->level_3."%" : "0%"; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                            <!-- /.col -->
                        </div>
                    </div>
                </div>
                <!-- /.box -->
            </div>
        </div>

    </section>
</div>
