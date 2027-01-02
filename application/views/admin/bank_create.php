<?php 
      $id             = '';
      $name           = '';
      $bank           = '';
      $branch         = '';
      $ifsc_code      = '';
      $account_number ='';

  if(!empty($data)){

    foreach ($data as $key) {
      $id             = $data->bank_id;
      $name           = $data->name;
      $bank           = $data->bank;
      $branch         = $data->branch;
      $ifsc_code      = $data->ifsc_code;
      $account_number = $data->account_number;

    }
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
                        <h4><i class="fa fa-list"></i>  Add Bank</h4>
                    </div>
                    <div class="col-md-6 text-right">
                         <a href="<?= base_url().'admin/Common_controller/bank_details'?>" class="btn btn-success pull-right marg-left10"><i class="fa fa-list marg-right10"></i>bank Listing</a> 
                    </div>
                </div>
            </div>
        </div>
        <!-- Left col -->
        <section class="col-lg-7 connectedSortable">
         
          <div class="box box-info">
            <div class="box-header">
              <i class="glyphicon glyphicon-fire "></i>

              <h3 class="box-title">Bank Create</h3>
              <!-- tools box -->
              <div class="pull-right box-tools">
                <button type="button" class="btn btn-info btn-sm" data-widget="remove" data-toggle="tooltip"
                        title="Remove">
                  <i class="fa fa-times"></i></button>
              </div>
              <!-- /. tools -->
            </div>
            <div class="box-body">
              <form action="<?=base_url().'admin/Common_controller/create_bank'?>" method="post" id="formdata">
                <div class="form-group">
                  <input type="hidden" name="token" value="<?=panel_token()?>"><input type="hidden" name="id" value="<?=$id?>" >
                  <input type="text" class="form-control" name="name" value="<?=$name?>" placeholder="Enter Account Holder">
                </div>
                 <div class="form-group">
                  <input type="text" class="form-control" name="bank" value="<?=$bank?>" placeholder="Enter Bank ">
                </div>
                <div class="form-group">
                  <input type="text" class="form-control" name="account_number" value="<?=$account_number?>" placeholder="Enter Account Number">
                </div>
                 <div class="form-group">
                  <input type="text" class="form-control" name="branch" value="<?=$branch?>" placeholder="Enter Branch ">
                </div>
                 <div class="form-group">
                  <input type="text" class="form-control" name="ifsc_code" value="<?=$ifsc_code?>" placeholder="Enter IfSC Code">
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
  <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.2/js/bootstrapValidator.min.js"></script>

  <script>
$(document).ready(function() {
   $('#formdata').bootstrapValidator({
       // To use feedback icons, ensure that you use Bootstrap v3.1.0 or later
       feedbackIcons: {
           valid: 'glyphicon glyphicon-ok',
           invalid: 'glyphicon glyphicon-remove',
           validating: 'glyphicon glyphicon-refresh'
       },
       fields: {
           name: {
               validators: {
                   notEmpty: {
                       message: 'The property category name is required and cannot be empty'
                   },
                   stringLength: {
                       min: 2,
                       max: 100,
                       message: 'The property category name must be more than 2 and less than 100 characters long'
                   }
               }
           },
            account_number: {
               validators: {
                   notEmpty: {
                       message: 'The property category account_number is required and cannot be empty'
                   },
                   stringLength: {
                       min: 2,
                       max: 100,
                       message: 'The property category account_number must be more than 2 and less than 100 characters long'
                   }
               }
           }, bank: {
               validators: {
                   notEmpty: {
                       message: 'The property category Bank is required and cannot be empty'
                   },
                   stringLength: {
                       min: 2,
                       max: 100,
                       message: 'The property category Bank must be more than 2 and less than 100 characters long'
                   }
               }
           },branch: {
               validators: {
                   notEmpty: {
                       message: 'The property category branch is required and cannot be empty'
                   },
                   stringLength: {
                       min: 2,
                       max: 100,
                       message: 'The property category branch must be more than 2 and less than 100 characters long'
                   }
               }
           },ifsc_code: {
               validators: {
                   notEmpty: {
                       message: 'The property category IFSC is required and cannot be empty'
                   },
                   stringLength: {
                       min: 2,
                       max: 100,
                       message: 'The property category IFSC must be more than 2 and less than 100 characters long'
                   }
               }
           }

       }
   });
});
</script>
