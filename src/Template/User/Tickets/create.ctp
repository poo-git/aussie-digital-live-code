<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Compose(Tickets)
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/user"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active"> <a href="#">Compose tickets</a></li>
        </ol>
    </section>
    <section class="content">


        <div class="box box-success">
            <!-- /.box-header -->
            <div class="box-body">
                    
                        <div class="col-lg-12 col-md-12 col-sm-12 newTickets alert-primary">

                            <h3 class=" text-center">Compose New Support Ticket</h3>
                           <div class="hr-div"> <hr></div>
                            <?php echo $this->Form->create($ticket, ['url' => '', "id" => "ticket-form", "class" => "form-horizontal", "enctype" => "multipart/form-data", "novalidate"]); ?>
							<div class="row">
                                <div class="form-group col-lg-4 col-md-4 col-sm-4">
                                    <label>Please Select Subject</label>

                                    <?php echo $this->Form->select('subject_id',$subjects,['class' => 'form-control']); ?>

                                    <?php if ($this->Form->isFieldError('subject_id')) { ?>
                                        <label id="subject-id-error" class="error" for="subject_id">
                                            <?php  echo $this->Form->error('subject_id'); ?>
                                        </label>
                                    <?php } ?>

                                </div>

                                <div class="form-group col-lg-4 col-md-4 col-sm-4">
                                    <label>Please Select Priority</label>
                                    <?php echo $this->Form->select('priority',['3'=>'Very High', '2' => 'High', '1' => 'Medium', '0' => 'Low'],['class' => 'form-control']); ?>

                                    <?php if ($this->Form->isFieldError('priority')) { ?>
                                        <label id="priority-error" class="error" for="priority">
                                            <?php  echo $this->Form->error('priority'); ?>
                                        </label>
                                    <?php } ?>

                                </div>

                                <div class="form-group col-lg-4 col-md-4 col-sm-4">
                                    <label>Current Status</label>
                                    <?php echo $this->Form->select('status',['1'=>'Open'],['class' => 'form-control']); ?>

                                    <?php if ($this->Form->isFieldError('status')) { ?>
                                        <label id="status-error" class="error" for="status">
                                            <?php  echo $this->Form->error('status'); ?>
                                        </label>
                                    <?php } ?>
                                </div>
                                </div>
								<div class="row">
                                <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                    <label>Please Enter Issue</label>
                                    <?php echo $this->Form->textarea('title',['class' => 'form-control', 'rows' => '14', 'id'=>'title']); ?>

                                    <?php if ($this->Form->isFieldError('title')) { ?>
                                        <label id="title-error" class="error" for="title">
                                            <?php  echo $this->Form->error('title'); ?>
                                        </label>
                                    <?php } ?>

                                </div>
                                

                                <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                    <button type="submit" class="btn btn-primary">Compose &amp; Send Ticket</button>
                                </div>
								</div>
                            </form>
                    </div>
                </div>
            </div>
    </section>
</div>

<script>

    $(document).ready(function () {
        $("#ticket-form").validate({
            rules: {
                subject_id: {
                    required: true,
                },
                status: {
                    required: true,
                },
                priority: {
                    required: true,
                },
                title: {
                    required: true,
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "subject_id") {
                    $("#subject_id").addClass("error");
                    $("#subject_id").after(error);
                }
                if (element.attr("name") == "status") {
                    $("#status").addClass("error");
                    $("#status").after(error);
                }
                if (element.attr("name") == "priority") {
                    $("#priority").addClass("error");
                    $("#priority").after(error);
                }
                if (element.attr("name") == "title") {
                    $("#title").addClass("error");
                    $("#title").after(error);
                }
            }
        });

    });
</script>    
