<?php

use Cake\I18n\Date;
?>
<div class="content-wrapper">

    <section class="content">

        <div class="box box-success">
            <!-- /.box-header -->
            <div class="box-body">

<?php echo $this->Flash->render() ?>

                <div class="">


                    <div class="">
					<!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border view-reply">
                        <span style="float: right;">
						<button onclick="goBack()" class="btn btn-primary">Go back</button>
						</span>
                        <h3 class="box-title">
						Ticket ID  
						<span class="badge badge-danger">#<?= $ticket->id ?></span>
                         Status
                            <span class="badge badge-<?= ($ticket->status == '1') ? "info" : "danger" ?>">
						<?= ($ticket->status == '1') ? "Open" : "Closed" ?>	</span>

						Priority <span class="badge badge-<?php if ($ticket->priority == "0") {
							echo "warning";
						} else if ($ticket->priority == "1") {
							echo "warning";
						} else if ($ticket->priority == "2") {
							echo "warning";
						} else if ($ticket->priority == "3") {
							echo "danger";
						} ?>">
						<?php
						if ($ticket->priority == "0") {
							echo "Low";
						} else if ($ticket->priority == "1") {
							echo "Medium";
						} else if ($ticket->priority == "2") {
							echo "High";
						} else if ($ticket->priority == "3") {
							echo "Very High";
						}
						?>
                            </span>
                                <!-- Category <span class="badge badge-success">Template Support</span> -->
                            Username
                            <span class="badge badge-info"><?= ucwords($ticket->user->name) ?></span>
                             </span>
                                <!-- Category <span class="badge badge-success">Template Support</span> -->
                            Useremail
                            <span class="badge badge-info"><?= ucwords($ticket->user->email) ?></span>
                        </h3>
</div>
                        <h3 class="subtt">Subject <span class="badge badge-default"><?= ucwords($ticket->subject->subject) ?></span></h3>

                        <h3 class="subms">Message (<small>From User</small>) <span style="white-space: inherit;word-break: break-word;display: initial;" class="badge badge-default"><?= ucfirst($ticket->title) ?></span></h3>

                        <div class="hr-div">
                            <hr>
                        </div>

<?php if ($ticket->replies) { ?>
                                    <?php foreach ($ticket->replies as $key => $reply) { ?>

                                <div class="card text-white bg-<?php echo ($reply->is_admin_replied == "1") ? "primary" : "info" ?> mt-3">
                                    <div class="card-header">
                                        <?php if ($reply->is_admin_replied == "1") { ?>

                                            <strong class="badge badge-warning">By <?= $reply->user->name ?></strong>

        <?php } else { ?>

                                            <strong class="badge badge-success">By <?= $reply->user->name ?></strong>

                                <?php } ?>

                                <?php
                                $created = new Date($reply->created);
                                $created = $created->format('m/d/Y');
                                ?>

                                    </div>
                                    <div class="card-body">
                                        <p class="card-text"> <?= ucfirst($reply->comment) ?></p>
                                    </div>
                                </div>

    <?php } ?>
<?php } ?>

<?php echo $this->Form->create($ticket_reply, ['url' => '', "id" => "reply-form", "class" => "form-horizontal mt-2", "enctype" => "multipart/form-data"]); ?>
                        <input type="hidden" name="ticket_id" value="<?= $ticket->id ?>">
                        <input type="hidden" name="user_id" value="<?= $admin_id ?>">
                        <div class="row">
                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                            <label>Make New Reply</label>
                            <textarea class="form-control" rows="8" id="comment" name="comment"></textarea>
                        </div>
                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                            <button type="submit" class="btn btn-primary">Reply Ticket</button>
                        </div>
                        </div>
                        </form>
                    </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<script>
    $(document).ready(function () {
        $("#reply-form").validate({
            rules: {
                comment: {
                    required: true,
                },
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "comment") {
                    $("#comment").addClass("error");
                    $("#comment").after(error);
                }
            }
        });
    });
</script>
