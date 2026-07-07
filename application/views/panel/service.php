<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Portfolio</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('panel/dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item active">Portfolio</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <?= $alert ?>
                    <div class="card">
                        <div class="card-header">
                             <h4 class="card-title">Portfolio</h4>
                            <a href="<?= site_url('panel/service/add') ?>" class="btn btn-sm btn-info float-right" title="Add"><i class="fas fa-user-plus"></i> Add</a>
                        </div> 
                        
                        <div class="card-body">
                            <form role="form" method="post" action="<?= site_url('panel/service/all') ?>">
                                <div class="row mt-2 mb-4">
                                    <!-- <div class="col-sm-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="filterserviceTitle" placeholder="service Name" name="filterserviceTitle" value="<?= set_value('filterserviceTitle') ?>">
                                        </div>
                                    </div> -->
                                    <div class="col-sm-3">
    <select class="custom-select" name="filterserviceCategory">
        <option value="">Select Category</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat->id ?>"
                <?= set_value('filterserviceCategory') == $cat->id ? 'selected' : '' ?>>
                <?= $cat->title ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="col-sm-3">
    <select class="custom-select" name="filterserviceSolution">
        <option value="">Select Services</option>
        <?php foreach ($solutions as $sol): ?>
            <option value="<?= $sol->id ?>"
                <?= set_value('filterserviceSolution') == $sol->id ? 'selected' : '' ?>>
                <?= $sol->title ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

 <div class="col-sm-3">
                                        <div class="form-group">
                                            <select class="custom-select" id="filterservicetatus" name="filterservicetatus">
                                                <option value="">Select Portfolio Status</option>
                                                <option value='Y' <?= set_value('filterservicetatus') == 'Y' ? 'selected' : '' ?>>Active</option>
                                                <option value='N' <?= set_value('filterservicetatus') == 'N' ? 'selected' : '' ?>>Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- <div class="col-sm-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control dateRangeTimePicker" id="filterserviceCreatedAt" placeholder="Created At" name="filterserviceCreatedAt" value="<?= set_value('filterserviceCreatedAt') ?>">
                                        </div>
                                    </div> -->
                                   
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary float-left">Search</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <table class="table table-bordered table-striped data-table-search-off">
                                <thead>
                                    <tr>
                                        <th>Sl.No.</th>
                                        <th>Image</th>
                                        <th>Project Name</th>
                                        <th>Status</th>
                                        <th>Options</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($services) : $i = 0;
                                        foreach ($services as $service) : $i++;
                                    ?>
                                            <tr>
                                                <td><?= $i ?></td>
                                                <td>
                                                    <?php if ($service->cover_img) { ?>
                                                        <img style="width:2.5rem;" src="<?= base_url('assets/uploads/service/') . htmlspecialchars($service->cover_img, ENT_QUOTES, 'UTF-8'); ?> ">
                                                    <?php } else { ?>
                                                        <img style="width:2.5rem;" src="<?= base_url('assets/panel/dist/img/album_cover.jpg')  ?> ">
                                                    <?php } ?>
                                                </td>
                                                <td><?= htmlspecialchars($service->title, ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td>
                                                    <span class="badge badge-<?= htmlspecialchars($service->active == '1' ? 'success' : 'danger', ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($service->active == '1' ? 'Active' : 'Inactive', ENT_QUOTES, 'UTF-8'); ?></span>
                                                </td>
                                                <td>
                                                    <a href="<?= site_url('panel/service/edit/' . $service->id . '/' . $service->language) ?>" title='Edit' class="btn-sm btn-primary"><i class="fas fa-user-edit"></i></a>
                                                    <a href="#" class="btn-sm btn-danger trigger_alert_modal" data-title="Confirm" data-desc="Are you sure want to delete this? <p class='text-danger'><i>(If you confirm, the item will be permanently removed from the server. The process cannot be reverted.)</i></p>" data-redirect="<?= site_url('panel/service/delete_service/' . $service->id) ?>" title='Delete'><i class="fas fa-trash-alt"></i></a>
                                                </td>
                                            </tr>
                                    <?php
                                        endforeach;
                                    endif;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div><!-- /.content-wrapper -->