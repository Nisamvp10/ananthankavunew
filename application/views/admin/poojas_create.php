<?php 
$id       = '';
  $pooja  = '';
  $amount = '';
  if(!empty($data)){

      $id     = $data->pooja_id;
      $pooja  = $data->poojas_name;
      $amount = $data->amount;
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
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="row">
          <div class="col-md-12">
                <div class="box box-body">
                    <div class="col-md-6">
                        <h4><i class="fa fa-list"></i>  Add Pooja</h4>
                    </div>
                    <div class="col-md-6 text-right">
                         <a href="<?= base_url().'admin/Common_controller/poojas'?>" class="btn btn-success pull-right marg-left10"><i class="fa fa-list marg-right10"></i>Poojas Listing</a> 
                    </div>
                </div>
            </div>
        </div>
        <!-- Left col -->
        <section class="col-lg-7 connectedSortable">
         
          <div class="box box-info">
            <div class="box-header">
              <i class="glyphicon glyphicon-fire "></i>

              <h3 class="box-title">Poojas Create</h3>
              <!-- tools box -->
              <div class="pull-right box-tools">
                <button type="button" class="btn btn-info btn-sm" data-widget="remove" data-toggle="tooltip"
                        title="Remove">
                  <i class="fa fa-times"></i></button>
              </div>
              <!-- /. tools -->
            </div>
            <div class="box-body">
              <form action="<?=base_url().'admin/Common_controller/create_poojas'?>" method="post">
                <div class="form-group">
                  <input type="text" class="form-control" name="pooja" value="<?=$pooja?>" placeholder="Enter Poojas">
                </div>
                <div class="form-group">
                  <input type="hidden" name="token" value="<?=panel_token()?>"><input type="hidden" name="id" value="<?=$id?>" >
                  <input type="text" class="form-control" name="amount" value="<?=$amount?>" placeholder="Amount">
                </div>
                 <button type="submit" class="pull-right btn btn-default" id="sendEmail">Send
                <i class="fa fa-arrow-circle-right"></i></button>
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