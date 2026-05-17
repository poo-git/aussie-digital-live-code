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

                                    <th>Source</th>
                                    <th>Links</th>
                                    <th>Distributed</th>
                                    <th>Status</th>
                                    <th>Comment</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                if(count($data)) {

                                    foreach ($data as $key => $value) {

                                        $twitter = !empty($value->twitter) ? explode(",", $value->twitter) : null;
                                        $facebook = !empty($value->facebook) ? explode(",", $value->facebook) : null;
                                        $linkedIn = !empty($value->linkedin) ? explode(",", $value->linkedin) : null;
                                        $youtube = !empty($value->youtube) ? explode(",", $value->youtube) : null;
                                        $reddit = !empty($value->reddit) ? explode(",", $value->reddit) : null;


                                        ?>
                                        <tr>
                                            <td>Facebook</td>
                                            <td>
                                                <?php
                                                if (count($facebook)) {
                                                    echo "<ul>";
                                                    foreach ($facebook as $fb) {
                                                        if (!empty($fb)) {
                                                            echo "<li>    <a href='" . $fb . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->facebook_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->facebook_status == '2')
                                                    echo "Pending";
                                                elseif($value->facebook_status == '1')
                                                    echo "Approved";
                                                elseif($value->facebook_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->facebook_status == '0')
                                                    echo $value->facebook_comment;
                                                else
                                                    echo "-";
                                                ?>
                                            </td>
                                        </tr>
                                        <!--twitter -->

                                        <tr>
                                            <td>Twitter</td>
                                            <td>
                                                <?php
                                                if ($twitter) {
                                                    echo "<ul>";
                                                    foreach ($twitter as $tw) {
                                                        if (!empty($tw)) {
                                                            echo "<li>    <a href='" . $tw . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->twitter_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->twitter_status == '2')
                                                    echo "Pending";
                                                elseif($value->twitter_status == '1')
                                                    echo "Approved";
                                                elseif($value->twitter_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->twitter_status == '0')
                                                    echo $value->twitter_comment;
                                                else
                                                    echo "-";
                                                ?>
                                            </td>
                                        </tr>
                                        <!--linkedIn -->
                                        <tr>
                                            <td>LinkedIn</td>
                                            <td>
                                                <?php
                                                if ($linkedIn) {
                                                    echo "<ul>";
                                                    foreach ($linkedIn as $li) {
                                                        if (!empty($tw)) {
                                                            echo "<li>    <a href='" . $li . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->linkedin_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->linkedin_status == '2')
                                                    echo "Pending";
                                                elseif($value->linkedin_status == '1')
                                                    echo "Approved";
                                                elseif($value->linkedin_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                if($value->linkedin_status == '0')
                                                    echo $value->linkedin_comment;
                                                else
                                                    echo "-";
                                                ?>
                                            </td>
                                        </tr>


                                        <!--Reddit -->
                                        <tr>
                                            <td>Reddit</td>
                                            <td>
                                                <?php
                                                if ($reddit) {
                                                    echo "<ul>";
                                                    foreach ($reddit as $rt) {
                                                        if (!empty($tw)) {
                                                            echo "<li>    <a href='" . $rt . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->reddit_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->reddit_status == '2')
                                                    echo "Pending";
                                                elseif($value->reddit_status == '1')
                                                    echo "Approved";
                                                elseif($value->reddit_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                if($value->reddit_status == '0')
                                                    echo $value->reddit_comment;
                                                else
                                                    echo "-";
                                                ?>
                                            </td>
                                        </tr>
                                        <!--Youtube -->
                                        <tr>
                                            <td>Youtube</td>
                                            <td>
                                                <?php
                                                if ($youtube) {
                                                    echo "<ul>";
                                                    foreach ($youtube as $ytb) {
                                                        if (!empty($tw)) {
                                                            echo "<li>    <a href='" . $ytb . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->youtube_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->youtube_status == '2')
                                                    echo "Pending";
                                                elseif($value->youtube_status == '1')
                                                    echo "Approved";
                                                elseif($value->youtube_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    if($value->youtube_status == '0')
                                                        echo $value->youtube_comment;
                                                    else
                                                        echo "-";
                                                ?>
                                            </td>



                                        </tr>
                                        <?php

                                    }
                                }else{ ?>
                                    <tr><td colspan="5" class="text-center">No records found</td></tr>

                                    <?php
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
