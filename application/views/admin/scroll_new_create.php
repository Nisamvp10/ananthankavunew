<?php 
      $id             = '';
      $scroll_news    = '';
     
  if(!empty($data)){

      $id             = $data->scroll_id;    
      $scroll_news    = $data->scroll_news;
  }

?>
<?php include('inc_header/header.php');?>
<?php include('inc_header/inc_side.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Scroll News</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="row">
          <div class="col-md-12">
                <div class="box box-body">
                    <div class="col-md-6">
                        <h4><i class="fa fa-list"></i>  Add Scroll News</h4>
                    </div>
                    <div class="col-md-6 text-right">
                         <a href="<?= base_url().'admin/slider/scroll_views'?>" class="btn btn-success pull-right marg-left10"><i class="fa fa-list marg-right10"></i>SCroll news Listing</a> 
                    </div>
                </div>
            </div>
        </div>
        <!-- Left col -->
        <section class="col-lg-7 connectedSortable">

            <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Scroll</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" action="<?=base_url().'admin/slider/scroll_insert'?>" enctype="multipart/form-data"  method="post" id="slider">
              <div class="box-body">
               <input type="hidden" name="token" value="<?=panel_token()?>"><input type="hidden" name="id" value="<?=$id?>">
                <div class="form-group">
                  <label for="exampleInputFile" >Add scroll news</label>
                  <textarea name="scroll" style="height: 200px;width: 100%"><?=$scroll_news?></textarea> 

                  <p class="help-block">Example block-level help text here.</p>
                </div>
                
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div>
            <div class="box-footer clearfix">
             
            </div>
          </div>

        </section>
      </div>
    

    </section>
  
  </div>
</div>
  <!-- /.content-wrapper -->
  <?php include('inc_header/footer.php');?>
  <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.2/js/bootstrapValidator.min.js"></script>

  <script>
$(document).ready(function() {
   $('#slider').bootstrapValidator({
       // To use feedback icons, ensure that you use Bootstrap v3.1.0 or later
       feedbackIcons: {
           valid: 'glyphicon glyphicon-ok',
           invalid: 'glyphicon glyphicon-remove',
           validating: 'glyphicon glyphicon-refresh'
       },
       fields: {
           scroll: {
               validators: {
                   notEmpty: {
                       message: 'The property category IFSC is required and cannot be empty'
                   },
                   stringLength: {
                       min: 2,
                       max: 2500,
                       message: 'The property category IFSC must be more than 2 and less than 100 characters long'
                   }
               }
           }
       }
   });
});
</script>
