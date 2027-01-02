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
                            <h4><i class="fa fa-plus"></i>  Scroll News</h4>
                        </div>
                        <div class="col-md-6 text-right">
                             <?php if(admin_can('notices','add')): ?><a href="<?= base_url().'admin/Slider/scroll_create'?>" class="btn btn-success pull-right marg-left10">
                              <i class="fa fa-plus marg-right10"></i>Add New</a><?php endif ?> 
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-header">
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>So/No</th>
                  <th>News</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                  <?php $i=1; foreach ($data as $key) {?>
                <tr>
                  <td><?=$i;?></td>
                  <td><?=$key->scroll_news?></td>

                  <td>
                    <?php if(admin_can('notices','delete')): ?><form method="post" style="display:inline" action="<?=base_url().'admin/slider/scroll_delete/'.$key->scroll_id.''?>" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="token" value="<?=panel_token()?>"><button aria-label="Delete" type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></button></form><?php endif ?>
                  <?php if(admin_can('notices','edit')): ?><a href="<?=base_url().'admin/Slider/scroll_create/'.$key->scroll_id.''?>">
                    <button type="button" class="btn btn-info btn-sm"><i class="fa fa-edit"></i></button>
                  </a><?php endif ?>

                </tr>
              <?php $i++;} ?>
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
       </div></section>     
           
          
<?php include('inc_header/footer.php');?>
