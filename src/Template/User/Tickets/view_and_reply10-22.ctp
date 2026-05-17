<?php 
use Cake\I18n\Date;
?>
<div class="content-wrapper">

    <section class="content">

        <div class="box box-success">
            <!-- /.box-header -->
            <div class="box-body">

            	<?php echo $this->Flash->render() ?>

            	<div class="row">
            		

					<div class="col-lg-12 col-md-12 col-sm-12">
				   		<h3>Ticket ID  <span class="badge badge-danger">#<?= $ticket->id?></span> 
					      Status 
					      <span class="badge badge-info">
                                                  <?php if($ticket->status == 1){
                                                    echo "Open";
                                                  }else{
                                                    echo "Close";  
                                                  }
					      	?>
					      </span> 

					      <!-- Priority <span class="badge badge-warning">High</span> -->

					      <!-- Category <span class="badge badge-success">Template Support</span> -->

					      Username 
					      <span class="badge badge-info"><?= ucwords($ticket->user->name) ?></span>
					   </h3>

					   <h3>Subject <span class="badge badge-default"><?= ucwords($ticket->subject->subject) ?></span></h3>

                                           <h3>Message (<small>By You</small>) <span class="badge badge-default" style="white-space: inherit;word-break: break-word;display: initial;"><?= ucfirst($ticket->title) ?></span></h3>

					   <div class="hr-div">
					      <hr>
					   </div>

					   <?php if($ticket->replies){ ?>
					   	<?php foreach ($ticket->replies as $key => $reply) { ?>
				   				
			   				<div class="card text-white bg-<?php echo ($reply->is_admin_replied == "1")?"primary":"info" ?> mt-2">
							  <div class="card-header">
								  	<?php if($reply->is_admin_replied == "1") {?>

							      		<strong class="badge badge-warning">By <?= $reply->user->name ?></strong>

							      	<?php } else {?>

							      		<strong class="badge badge-success">By <?= $reply->user->name ?></strong>

							      	<?php } ?>

							      	<?php $created = new Date($reply->created);
	        							$created = $created->format('m/d/Y');
	    							?>

							  </div>
							  <div class="card-body">
							    <p class="card-text"> <?= ucfirst($reply->comment)?></p>
							  </div>
							</div>

					   	<?php } ?>
					   <?php } ?>
                                           
					   	<?php 
                                                if($ticket->status == 1){
                                                echo $this->Form->create($ticket_reply, ['url' => '', "id" => "reply-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
						   <div class="form-group col-lg-12 col-md-12 col-sm-12">
						      <label>Make New Reply</label>
						      <textarea class="form-control" rows="8" id="comment" name="comment"></textarea>
						   </div>
						   <div class="form-group col-lg-12 col-md-12 col-sm-12">
						      <button type="submit" class="btn btn-primary">Reply Ticket</button>
						   </div>
						</form>
                                                <?php } ?>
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
