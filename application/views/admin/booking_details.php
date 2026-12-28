<?php include('inc_header/header.php');?>
<?php include('inc_header/inc_side.php');?>

 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Data Tables
        <small>advanced tables</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Tables</a></li>
        <li class="active">Data tables</li>
      </ol>
    </section>
 <section class="content">
      <div class="row">
          <div class="box">
            <div class="row">
              <div class="col-md-12">
                    <div class="box box-body">
                        <div class="col-md-6">
                            <h4><i class="fa fa-plus"></i>  Booking Details</h4>
                        </div>
                        <div class="col-md-6 text-right">
                             <a href="javascript:void(0)" class="btn btn-success pull-right marg-left10 refresh">
                              <i class="fa fa-refresh marg-right10"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-header">
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>So/No</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Age</th>
                  <th>Star</th>
                  <th>Date</th>
                  <th>Country</th>
                  <th>Phone No</th>
                  <th>Pooja</th>
                  <th>Reciept</th>
                  <th>Address</th>
                  <th>message</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                  <?php $i=1; foreach ($data as $key) {?>
                <tr>
                  <td><?=$i;?></td>
                  <td><?=$key->customer_name?></td>
                  <td><?=$key->email?></td>
                  <td><?=$key->age?></td>
                  <td><?=$key->star?></td>
                  <td><?=$key->date?></td>
                  <td><?=$key->country?></td>
                  <td><?=$key->ph?></td>
                  <td><?=$key->pooja?></td>
                  <td>
                     <?php
                      if(!empty($key->path)){?>
                        <a href="<?=base_url().'/uploads/'.$key->path.''?>">
                          <button type="button" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></button>
                        </a>
                <?php } ?>
                  </td>
                  <td><?=$key->address?></td>
                  <td><?=$key->message?></td>

                  <td>
                    <a href="<?=base_url().'admin/Common_controller/booking_delete/'.$key->booking_id.''?>">
                    <button type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></button>
                  </a>


                </tr>
              <?php $i++;} ?>
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
       </div></section>


<?php include('inc_header/footer.php');?>

<script type="text/javascript">
    $(document).ready(function(){
        $('.refresh').click(function(){
            location.reload(true);
        });
    });
</script>
