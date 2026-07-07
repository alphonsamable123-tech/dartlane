<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Branches</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('panel/dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item active">Branches</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-dark">
                        <div class="card-header">
                            <h3 class="card-title">All Branches</h3>
                            <div class="card-tools">
                                <a href="<?= site_url('panel/branch/add') ?>" class="btn btn-success btn-sm">
                                    <i class="fa fa-plus"></i> Add
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Sort Order</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($branches)) : ?>
                                        <?php foreach ($branches as $i => $branch) : ?>
                                            <tr>
                                                <td><?= $i + 1 ?></td>
                                                <td>
                                                    <?php if (!empty($branch->image)) : ?>
                                                        <img src="<?= base_url('assets/uploads/branches/' . $branch->image) ?>"
                                                             width="50" height="50" style="object-fit:cover;">
                                                    <?php else : ?>
                                                        <img src="<?= base_url('images/icons-red/india.png') ?>" width="50">
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($branch->title) ?></td>
                                                <td><?= htmlspecialchars($branch->phone) ?></td>
                                                <td><?= htmlspecialchars($branch->email) ?></td>
                                                <td><?= $branch->sort_order ?></td>
                                                <td>
                                                    <a href="<?= site_url('panel/branch/edit/' . $branch->id) ?>"
                                                       class="btn btn-primary btn-sm">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                    <a href="<?= site_url('panel/branch/delete/' . $branch->id) ?>"
                                                       class="btn btn-danger btn-sm"
                                                       onclick="return confirm('Are you sure?')">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr><td colspan="7" class="text-center">No branches found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>