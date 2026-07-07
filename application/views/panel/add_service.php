<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">service</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('panel/dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('panel/service/all') ?>">service</a></li>
                        <li class="breadcrumb-item active">Edit</li>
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
                <?= $alert ?>
                <div class="card card-dark">
                    <div class="card-header">
                        <h3 class="card-title">Edit</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">

                        <!-- form start -->
                        <form role="form" method="post" action="<?= site_url('panel/service/edit/' . $id . '/' . $current_language->id) ?>" enctype="multipart/form-data" id="serviceForm">
                            <!-- hidden-->
                            <input type="hidden" name="hid_lang_id" value="<?= $current_language->id ?>" id="hid_lang_id">
                            <input type="hidden" name="hid_service_id" value="<?= $id ?>" id="hid_service_id">
                            <?php if ($languages && count($languages) > 1 && $controller_config['disable_pr_languages'] != TRUE) : ?>
                                <ul class="nav nav-tabs mb-4" id="service-content-below-tab" role="tablist">
                                    <?php
                                    $i = 1;
                                    foreach ($languages as $language) :
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?= in_array($language->id, $service_languages) && $language->id != $current_language->id ? ' bg-navy' : '' ?><?= $language->id == $current_language->id ? ' active bg-success' : '' ?>" href="<?= base_url('panel/service/edit/' . $id . '/' . $language->id) ?>" role="tab" aria-selected="true"><?= $language->name ?></a>
                                        </li>
                                    <?php
                                    endforeach;
                                    ?>
                                </ul>
                            <?php endif; ?>
                            <div class="row">
                                <?php if ($controller_config['disable_pr_category'] !== TRUE) : ?>
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label for="serviceCategory">Category<span class="text-danger">*</span></label>
                                        <select class="custom-select" id="serviceCategory" name="serviceCategory">
                                            <option value="">Select</option>
                                            <?php if ($service_category) : ?>
                                                <?php foreach ($service_category as $category) : ?>
                                                    <option value="<?= $category->id ?>"
                                                        <?= !empty($service->category_id) && $service->category_id == $category->id ? 'selected' : '' ?>>
                                                        <?= $category->title ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <?= form_error('serviceCategory'); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="form-group col-sm-12">
                                    <label for="serviceName">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" id="serviceName" placeholder="Name" name="serviceName" value="<?= set_value('serviceName', empty($service->title) ? '' : $service->title) ?>">
                                    <?php echo form_error('serviceName'); ?>
                                </div>

                                <?php if ($controller_config['disable_pr_title'] != TRUE) : ?>
                                    <div class="form-group col-sm-12">
                                        <label for="serviceTitle">Title <span class="text-danger"></span></label>
                                        <input type="text" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" id="serviceTitle" placeholder="Title" name="serviceTitle" value="<?= set_value('serviceTitle', empty($service->title) ? '' : $service->title) ?>" onchange="generate_slug_title(this, 'serviceSlugTitle')">
                                        <?php echo form_error('serviceTitle'); ?>
                                    </div>
                                <?php endif; ?>
                           <?php if ($controller_config['disable_pr_slugtitle'] != TRUE) : ?>
    <div class="form-group col-sm-12">
        <label for="serviceSlugTitle">Slug Title <span class="text-danger"></span></label>
        <input 
            type="text" 
            class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" 
            id="serviceSlugTitle" 
            placeholder="Slug Title" 
            name="serviceSlugTitle" 
            value="<?= set_value('serviceSlugTitle', empty($service->title_slug) ? '' : $service->title_slug) ?>"
            readonly
        >
        <?php echo form_error('serviceSlugTitle'); ?>
    </div>
<?php endif; ?>
                                <?php if ($controller_config['disable_pr_subtitle'] != TRUE) : ?>
                                    <div class="form-group col-sm-12">
                                        <label for="serviceSubtitle">Subtitle</label>
                                        <input type="text" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" id="serviceSubtitle" placeholder="Subtitle" name="serviceSubtitle" value="<?= set_value('serviceSubtitle', empty($service->subtitle) ? '' : $service->subtitle) ?>">
                                        <?php echo form_error('serviceSubtitle'); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($controller_config['disable_pr_author'] !== TRUE) : ?>
                                    <div class="form-group col-sm-12">
                                        <label for="serviceAuthor">Author</label>
                                        <select class="custom-select" id="serviceAuthor" name="serviceAuthor">
                                            <option value="">Select</option>
                                            <?php if ($authors) : ?><?php foreach ($authors as $author) : ?>
                                            <option value="<?= $author->id ?>" <?= set_value('serviceAuthor', empty($service->author) ? '' : $service->author) == $author->id ? 'selected' : '' ?>><?= $author->name ?></option>
                                            <?php endforeach; ?><?php endif; ?>
                                        </select>

                                        <?php echo form_error('serviceAuthor'); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($controller_config['disable_pr_short_desc'] != TRUE) : ?>
                                    <div class="form-group col-sm-12">
                                        <label for="serviceShortDesc">Short Description</label>
                                        <textarea class="form-control ckeditor" <?= $current_language->direction == 'rtl' ? 'data-dir="rtl"' : '' ?> id="serviceShortDesc" placeholder="Short Description" name="serviceShortDesc"><?= set_value('serviceShortDesc', empty($service->short_desc) ? '' : $service->short_desc) ?></textarea>
                                        <?php echo form_error('serviceShortDesc'); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="form-group col-sm-12">
                                    <label for="serviceDescription">Description</label>
                                    <textarea class="form-control ckeditor" <?= $current_language->direction == 'rtl' ? 'data-dir="rtl"' : '' ?> id="serviceDescription" placeholder="Description" name="serviceDescription"><?= set_value('serviceDescription', empty($service->description) ? '' : $service->description) ?></textarea>
                                    <?php echo form_error('serviceDescription'); ?>
                                </div>
                                <!-- Additional Info -->
                                    <?php if ($controller_config['disable_pr_additonal_info'] !== TRUE) : ?>
                                        <div class="form-group col-sm-12">
                                            <label for="serviceAdditonalInfo">Additional Information</label>
                                            <textarea class="form-control ckeditor" 
                                                      id="serviceAdditonalInfo" 
                                                      name="serviceAdditonalInfo" 
                                                      placeholder="Additional Information"><?= set_value('serviceAdditonalInfo', $service->additonal_info ?? '') ?></textarea>
                                            <?= form_error('serviceAdditonalInfo'); ?>
                                        </div>
                                    <?php endif; ?>



                                <?php if ($controller_config['disable_pr_additonal_info_city'] !== TRUE) : ?>



                                <div class="container">
    <!-- Existing data rows -->
    <?php foreach ($service_additional_info as $index => $info): ?>
    <div class="row mb-2" data-id="<?= $info->id ?>">
        <div class="form-group col-sm-5">
            <label for="cityName_<?= $index ?>">City Name</label>
            <input type="text" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>"
                id="cityName_<?= $index ?>" placeholder="Enter City" name="cityName[]" 
                value="<?= htmlspecialchars($info->title) ?>">
            <?php echo form_error('cityName[]'); ?>
        </div>
        <div class="form-group col-sm-5">
            <label for="percentage_<?= $index ?>">Percentage</label>
            <input type="number" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>"
                id="percentage_<?= $index ?>" placeholder="Enter Percentage" name="percentage[]" 
                value="<?= $info->count ?>" min="0" max="100">
            <?php echo form_error('percentage[]'); ?>
        </div>
        <div class="form-group col-sm-2 mt-4">
            <button type="button" class="btn btn-danger removeRow">X</button>
        </div>
        <input type="hidden" name="record_id[]" value="<?= $info->id ?>">
    </div>
    <?php endforeach; ?>

    <!-- Button to add more -->
    <div class="form-group col-sm-12 mt-4">
        <button type="button" class="btn btn-success" id="addRow">+ Add Another</button>
    </div>

    <!-- Container for dynamically added rows -->
    <div id="dynamicRows"></div>
</div>

<script>
document.getElementById('addRow').addEventListener('click', function() {
    let container = document.getElementById('dynamicRows');
    let timestamp = new Date().getTime();
    let newRow = `
        <div class="row mb-2" data-id="new_${timestamp}">
            <div class="form-group col-sm-5">
                <label for="cityName_${timestamp}">City Name</label>
                <input type="text" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" 
                    id="cityName_${timestamp}" placeholder="Enter City" name="cityName[]">
            </div>
            <div class="form-group col-sm-5">
                <label for="percentage_${timestamp}">Percentage</label>
                <input type="number" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" 
                    id="percentage_${timestamp}" placeholder="Enter Percentage" name="percentage[]" min="0" max="100">
            </div>
            <div class="form-group col-sm-2 mt-4">
                <button type="button" class="btn btn-danger removeRow">X</button>
            </div>
            <input type="hidden" name="record_id[]" value="new">
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newRow);
});

// Remove row
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('removeRow')) {
        e.target.closest('.row').remove();
    }
});
</script>


<?php endif; ?>



                                

                                <?php if ($controller_config['disable_pr_cover_img'] !== TRUE) : ?>
                                    <div class="form-group col-sm-12">
                                        <label for="serviceCoverImg">Cover Image</label>
                                        <div class="tower-file">
                                            <input type="file" class="custom_fileInput" name="serviceCoverImg" id="serviceCoverImg" accept=".png,.jpg,.jpeg">
                                            <label for="serviceCoverImg" class="tower-file-button"> <span class="mdi mdi-upload"></span>Browse </label>
                                            <button type="button" class="tower-file-clear tower-file-button">
                                                Clear
                                            </button>
                                        </div>
                                        <?= form_error('serviceCoverImg') ?>
                                        <div id="serviceCoverImgError" class="error-text"><?= $serviceCoverImgError ?></div>
                                    </div>
                                    <?php if (!empty($service->cover_img)) : ?>
                                        <div class="col-sm-12">
                                            <div class="file-img-container">
                                                <div class="file-img-container-option">
                                                    <a href="javascript:void(0)" class="file_edit_btn trigger_alert_modal" data-title="Confirm" data-desc="Are you sure want to delete this?" data-redirect="<?= base_url('panel/service/delete_cover_img/' . $service->id . '/' . $service->language) ?>"><i class="fas fa-trash"></i> </a>
                                                </div>
                                                <img src="<?= base_url('assets/uploads/service/thumb_' . $service->cover_img) ?>" class="img-fluid" />
                                            </div>
                                        </div>
                                         <div class="form-group col-sm-12">
                                    <label for="" class="text-danger"><i>* Image dimension should be 690 x 1280px (Width x Height) and less than 100kb in size are recommended. Image types supported include jpg, jpeg and png. *</i></label>
                                </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                               
                                <?php if ($controller_config['disable_pr_back_cover_img'] !== TRUE) : ?>
                                    <div class="form-group col-sm-12">
                                        <label for="serviceCoverImg">Back Cover Image <a href="javascript:void(0)" class="text-info" data-toggle="tooltip" data-placement="top" title="<?= config_item('MAX_IMG_FILE_SIZE_MSG') ?>"><i class="fa fa-info-circle"></i></a></label>
                                        <div class="tower-file">
                                            <input type="file" class="custom_fileInput" name="serviceBackCoverImg" id="serviceBackCoverImg" accept=".png,.jpg,.jpeg">
                                            <label for="serviceBackCoverImg" class="tower-file-button"> <span class="mdi mdi-upload"></span>Browse </label>
                                            <button type="button" class="tower-file-clear tower-file-button">
                                                Clear
                                            </button>
                                        </div>
                                        <?= form_error('serviceBackCoverImg') ?>
                                        <div id="serviceCoverImgError" class="error-text"><?= $serviceBackCoverImgError ?></div>
                                    </div>
                                    <?php if (!empty($service->additional_img)) : ?>
                                        <div class="col-sm-12">
                                            <div class="file-img-container">
                                                <div class="file-img-container-option">
                                                    <a href="javascript:void(0)" class="file_edit_btn trigger_alert_modal" data-title="Confirm" data-desc="Are you sure want to delete this?" data-redirect="<?= base_url('panel/service/delete_back_cover_img/' . $service->id . '/' . $service->language) ?>"><i class="fas fa-trash"></i> </a>
                                                </div>
                                                <img src="<?= base_url('assets/uploads/service/thumb_' . $service->additional_img) ?>" class="img-fluid" />
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if ($controller_config['disable_pr_document'] !== TRUE) : ?>
                                    <div class="form-group col-sm-12">
                                        <label for="serviceDocumentFile">Documents <a href="javascript:void(0)" class="text-info" data-toggle="tooltip" data-placement="top" title="<?= config_item('MAX_IMG_FILE_SIZE_MSG') ?>"><i class="fa fa-info-circle"></i></a></label>
                                        <div class="tower-file">
                                            <input type="file" class="custom_fileInput" multiple name="serviceDocumentFile[]" id="serviceDocumentFile" accept=".pdf">
                                            <label for="serviceDocumentFile" class="tower-file-button"> <span class="mdi mdi-upload"></span>Browse </label>
                                            <button type="button" class="tower-file-clear tower-file-button">
                                                Clear
                                            </button>
                                        </div>
                                        <?php if ($serviceDocumentError) { ?>
                                            <div id="serviceDocumentError" class="error-text">

                                                <?= $serviceDocumentError[0]['error_message'] ?>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <?php if (!empty($service_documents)) : $i = 1; ?>
                                        <div class="col-sm-12 col-md-4">
                                            <table class="table table-bordered table-sm">
                                                <thead>
                                                    <tr>
                                                        <th colspan="2" class="text-center">Uploaded Doucuments</th>
                                                    </tr>
                                                </thead>
                                                <!-- <tbody>
                                                    <?php foreach ($service_documents as $service_document) : ?>
                                                        <tr>
                                                            <td>
                                                                <a href="<?= base_url('assets/uploads/document/' . $service_document->file) ?>" target="_blank">Document <?= $i ?></a>
                                                            </td>
                                                            <td align="center"><a href="<?= base_url('panel/service/delete_service_document/' . $service_document->service_id . '/' . $service_document->id) ?>" class="text-danger" title="Delete"><i class="fas fa-trash"></i></a></td>
                                                        </tr>
                                                    <?php
                                                        $i++;
                                                    endforeach;
                                                    ?>
                                                </tbody> -->
                                                <tbody>
                                                    <?php foreach ($service_documents as $service_document) : ?>
                                                        <tr id="doc-<?= $service_document->id ?>">
                                                            <td>

                                                                <a href="<?= base_url('assets/uploads/document/' . $service_document->file) ?>" target="_blank" class="ml-2">
                                                                    <i class="fas fa-file-alt fa-2x"></i>
                                                                </a>
                                                            </td>
                                                            <td> <input type="text"
                                                                    class="form-control doc-title-input"
                                                                    data-id="<?= $service_document->id ?>"
                                                                    value="<?= htmlspecialchars($service_document->title ?? 'Document ' . $i) ?>">
                                                            </td>
                                                            <td align="center">
                                                                <a href="<?= base_url('panel/service/delete_service_document/' . $service_document->service_id . '/' . $service_document->id) ?>"
                                                                    class="text-danger" title="Delete">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <?php $i++; ?>
                                                    <?php endforeach; ?>
                                                </tbody>

                                            </table>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>


                                <?php if ($controller_config['disable_pr_images'] !== TRUE) : ?>
                                    <div class="form-group col-sm-12" id="serviceserviceFileContainer">
                                        <label for="serviceserviceFile">service Images</label>
                                        <button type="button" class="btn btn-default" onclick="service_update_modal_show()">
                                            <i class="fas fa-plus-circle"></i> Add File
                                        </button>
                                        <div class="card collapsed-card card-olive mt-3" style="<?= !$service_images ? 'display:none' : '' ?>" id="serviceImagesContainer">
                                            <div class="card-header">
                                                <h3 class="card-title">Uploaded service Images</h3>
                                                <div class="card-tools">
                                                    <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                                                        <i class="fas fa-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-12" id="serviceImagesGridView">
                                                        <?php if ($service_images) : foreach ($service_images as $service_image) : ?>
                                                                <div class="file-img-container">
                                                                    <div class="file-img-container-option">
                                                                        <a href="javascript:void(0)" class="file_edit_btn" title="Delete" onclick="service_file_delete('<?= $service_image->id ?>')"><i class="fas fa-trash"></i> </a>
                                                                        <a href="<?= base_url('panel/service/edit_file/' . $service_image->service_id . '/' . $service_image->id) ?>" class="file_edit_btn" title="Edit" data-file-title="<?= $service_image->title ?>"><i class="fas fa-edit"></i> </a>
                                                                    </div>
                                                                    <img src="<?= base_url('assets/uploads/service/thumb_' . $service_image->file) ?>" class="img-fluid" />
                                                                    <div class="file-img-title"><span title="<?= $service_image->title ?>"><?= $service_image->title ?: '--' ?></span>
                                                                    </div>
                                                                </div>
                                                        <?php
                                                            endforeach;
                                                        endif;
                                                        ?>
                                                    </div>
                                                </div>
                                                <!-- /.card-body -->
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group col-sm-12">
                                        <label for="" class="text-danger"><i>* Image dimension should be 300 x 300px (Width x Height) and less than 100kb in size are recommended. Image types supported include jpg, jpeg and png. *</i></label>
                                    </div>
                                <?php endif; ?>
                                <?php if ($controller_config['disable_pr_status'] !== TRUE) : ?>
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label for="serviceStatus">Status<span class="text-danger">*</span></label>
                                        <select class="custom-select" id="serviceStatus" name="serviceStatus">
                                            <option value='Y' <?= $service->active == '1' ? 'selected' : '' ?>>
                                                Active
                                            </option>
                                            <option value='N' <?= $service->active != '1' ? 'selected' : '' ?>>
                                                Inactive
                                            </option>
                                        </select>
                                        <?php echo form_error('serviceStatus'); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($controller_config['disable_pr_note'] != TRUE) : ?>
                                        <div class="form-group col-sm-12">
                                            <label for="serviceNote">Privacy policy</label>
                                            <textarea class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" id="serviceNote" placeholder="Note" name="serviceNote"><?= set_value('serviceNote', empty($service->note) ? '' : $service->note) ?></textarea>
                                            <?php echo form_error('serviceNote'); ?>
                                        </div>
                                    <?php endif; ?>

                                <div class="col-sm-12 mt-4">
                                    <button type="submit" class="btn btn-success float-right">Save
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<div class="modal fade" id="serviceFileUpdateModal" tabindex="-1" role="dialog" aria-labelledby="serviceFileUpdateModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="<?= base_url('panel/service/ajax_add_service_file/' . $id . '/' . $lang) ?>" method="post" id="serviceFileUpdateModalForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceFileUpdateModalTitle">Add service File</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="serviceFileUpdateModalBody">
                    <div class="form-group col-sm-12">
                        <label for="serviceFileUpdateTitle">Title</label>
                        <input type="text" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" id="serviceFileUpdateTitle" placeholder="Title" name="serviceFileUpdateTitle" value="">
                    </div>
                    <div class="form-group col-sm-12">
                        <label for="serviceFileUpdateBrowse">service Image <a href="javascript:void(0)" class="text-info" data-toggle="tooltip" data-placement="top" title="<?= config_item('MAX_IMG_FILE_SIZE_MSG') ?>"><i class="fa fa-info-circle"></i></a></label>
                        <div class="tower-file">
                            <input type="file" class="custom_fileInput" name="serviceFileUpdateBrowse" id="serviceFileUpdateBrowse" accept=".png,.jpg,.jpeg">
                            <label for="serviceFileUpdateBrowse" class="tower-file-button"> <span class="mdi mdi-upload"></span>Browse </label>
                            <button type="button" class="tower-file-clear tower-file-button">
                                Clear
                            </button>
                        </div>
                        <div id="serviceFileUpdateError" class="error-text"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" data-redirect="" id="submitserviceFileUpdateBtn">
                        Submit
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="serviceFileEditModal" tabindex="-1" role="dialog" aria-labelledby="serviceFileEditModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="<?= base_url('panel/service/ajax_service_file_description/' . $id . '/' . $lang) ?>" method="post" id="serviceFileEditModalForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceFileEditModalTitle">Edit File</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="serviceFileEditModalBody">
                    <input type="hidden" name="service_file_id" id="service_file_id">
                    <div class="form-group col-sm-12">
                        <label for="serviceFileTitle">Title</label>
                        <input type="text" class="form-control <?= $current_language->direction == 'rtl' ? 'direction-rtl' : '' ?>" id="serviceFileTitle" placeholder="Title" name="serviceFileTitle" value="">
                        <div id="serviceFileEditError" class="error-text"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" data-redirect="" id="serviceFileEditModalBtn">
                        Submit
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="deleteserviceFileModal" tabindex="-1" role="dialog" aria-labelledby="deleteserviceFileModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="<?= base_url('panel/service/ajax_delete_service_file/' . $id . '/' . $lang) ?>" method="post" id="deleteserviceFileModalForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteserviceFileModalTitle">Confirm</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="deleteserviceFileModalBody">
                    <input type="hidden" name="deleteserviceFileId" id="deleteserviceFileId">
                    <p>Are you sure want to delete this file?</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" data-redirect="" id="deleteserviceConfirmBtn">
                        Confirm
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js" integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous"></script>
<script>
    $('#serviceFileUpdateModalForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false, // required for file upload
            contentType: false, // required for file upload
            success: function(response) {
                console.log("Upload success", response);

                // Close modal
                $('#serviceFileUpdateModal').modal('hide');

                // Reload after 3 seconds (3000ms)
                location.reload();
            },
            error: function(xhr) {
                console.error("Upload failed", xhr.responseText);
            }
        });
    });

    $('#deleteserviceFileModalForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log("File deleted successfully", response);

                $('#deleteserviceFileModal').modal('hide');

                location.reload();
            },
            error: function(xhr) {
                console.error("Delete failed", xhr.responseText);
            }
        });
    });

    $(document).on('change', '.doc-title-input', function() {
        let input = $(this);
        let docId = input.data('id');
        let newTitle = input.val();

        // reset states first
        input.removeClass("is-valid is-invalid");

        $.ajax({
            url: "<?= base_url('panel/service/ajax_update_service_document_title') ?>",
            type: "POST",
            data: {
                doc_id: docId,
                title: newTitle
            },
            success: function(response) {
                if (response.success) {
                    input.addClass("is-valid");
                } else {
                    input.addClass("is-invalid");
                }
                setTimeout(() => input.removeClass("is-valid is-invalid"), 2000);
            },
            error: function() {
                input.addClass("is-invalid");
                setTimeout(() => input.removeClass("is-invalid"), 2000);
            }
        });
    });

    //function to show the service file add modal
    function service_update_modal_show() {
        $('#serviceFileUpdateBrowse').val('').trigger('change');
        $('#serviceFileUpdateTitle').val('');
        $('#serviceFileUpdateError').html('');
        $('#serviceFileUpdateModal').modal('show');
    }

    //ajax form submit to submit the service file
    $('#serviceFileUpdateModalForm').ajaxForm({
        success: function(data) {
            if (data == true) {
                get_service_files();
                $('#serviceFileUpdateBrowse').val('').trigger('change');
                $('#serviceFileUpdateTitle').val('');
                $('#serviceFileUpdateError').html('');
                $('#serviceFileUpdateModal').modal('hide');
            } else {
                $('#serviceFileUpdateError').html(data);
            }
        }
    });

    //function to get all the service files
    function get_service_files() {
        var service_id = $('#hid_service_id').val();
        var language_id = $('#hid_lang_id').val();
        $.ajax({
            url: BASE_URL + 'panel/service/ajax_get_service_files',
            type: 'POST',
            data: {
                service_id: service_id,
                language_id: language_id
            },
            success: function(data) {
                if (data.trim().length > 0) {
                    $('#serviceImagesContainer').show();
                    $('#serviceImagesGridView').html(data);
                } else {
                    $('#serviceImagesGridView').html('');
                    $('#serviceImagesContainer').hide();
                }
            }
        })
    }

    //function to edit the service file description
    function service_file_edit(e, file_id) {
        $('#serviceFileTitle').val('');
        $('#serviceFileEditError').html('');
        var title = $(e).data('file-title');
        if (title) {
            $('#serviceFileTitle').val(title);
        }
        $('#service_file_id').val(file_id);
        $('#serviceFileEditModal').modal('show');
    }

    //function to edit service file description
    $('#serviceFileEditModalForm').ajaxForm({
        success: function(data) {
            if (data == true) {
                $('#service_file_id').val('');
                $('#serviceFileTitle').val('');
                $('#serviceFileEditModal').modal('hide');
                get_service_files();
            } else {
                $('#serviceFileEditError').html(data);
            }
        }
    });

    //function to show modal to confirm delete file
    function service_file_delete(file_id) {
        if (file_id > 0) {
            $('#deleteserviceFileId').val(file_id);
            $('#deleteserviceFileModal').modal('show');
        }
    }

    //ajax from confirm submit to delete the service file
    $('#deleteserviceFileModalForm').ajaxForm({
        success: function(data) {
            if (data == true) {
                $('#deleteserviceFileId').val('');
                $('#deleteserviceFileModal').modal('hide');
                get_service_files();
            }
        }
    });

    //function to show the modal to add service file
    function temp_add_service() {
        $('#serviceFileBrowse').val('').trigger('change');
        $('#serviceFileTitle').val('');
        $('#serviceFileAddError').html('');
        $('#serviceFileAddModal').modal('show');
    }

    //function to temporarily add service file in hidden file input and description in hidden input and preview the file
    function temp_add_service_file() {
        $('#serviceFileAddError').html('');
        $('#serviceFileAddError').hide();
        var fileLength = $('#serviceFileBrowse')[0].files.length;
        if (fileLength > 0) {
            var serviceFileTitle = $('#serviceFileTitle').val();
            var hiddenFileLength = +($('.hiddenserviceFile').length) + 1;
            $('#serviceFilesCount').val(hiddenFileLength);
            $('#serviceFileContainer').append('<input type="file" id="serviceFile_' + hiddenFileLength + '" name="serviceFile_' + hiddenFileLength + '" class="hiddenserviceFile" style="display: none;">');
            $('#serviceFileContainer').append('<input type="hidden" id="serviceFileTitle_' + hiddenFileLength + '" name="serviceFileTitle_' + hiddenFileLength + '" class="hiddenserviceFileTitle" value="' + serviceFileTitle + '">');
            $('#serviceFile_' + hiddenFileLength).prop('files', $('#serviceFileBrowse')[0].files);
            $('#serviceFile_' + hiddenFileLength).trigger('change');
            if ($('#serviceFile_' + hiddenFileLength)[0].files.length > 0) {
                var reader = new FileReader();
                reader.onload = function(el) {
                    var append_img = '<div class="file-img-container" id="serviceFile_' + hiddenFileLength + '_img_container">' +
                        '<div class="file-img-container-option">' +
                        '<a href="javascript:void(0)" ' +
                        'class="file_edit_btn" title="Delete" ' +
                        'onclick="temp_service_file_delete(' + hiddenFileLength + ')">' +
                        '<i	class="fas fa-trash"></i> </a>' +
                        '<a href="javascript:void(0)" class="file_edit_btn" title="Edit" ' +
                        ' onclick="temp_edit_service_file_btn(' + hiddenFileLength + ')"><i	class="fas fa-edit"></i> </a></div>' +
                        '<img src="' + el.target.result + '" class="img-fluid" id="serviceFile_' + hiddenFileLength + '_img"/>';
                    if (serviceFileTitle.length > 0) {
                        append_img += '<div class="file-img-title" id="serviceFile_' + hiddenFileLength + '_img_title"><span title="">' + serviceFileTitle + '</span></div>';
                    } else {
                        append_img += '<div class="file-img-title" id="serviceFile_' + hiddenFileLength + '_img_title"><span title="">--</span></div>';
                    }
                    append_img += '</div>';
                    $('#serviceImagesGridView').append(append_img);
                    $('#serviceImagesContainer').show();
                }
                reader.readAsDataURL($('#serviceFile_' + hiddenFileLength)[0].files[0]);
            }
            $('#serviceFileBrowse').val('').trigger('change');
            $('#serviceFileTitle').val('');
            $('#serviceFileAddModal').modal('hide');
        } else {
            $('#serviceFileAddError').html('File required.');
            $('#serviceFileAddError').show();
        }
    }

    //function to edit temporarily added service file description
    function temp_edit_service_file_btn(temp_id) {
        $('#temp_service_file_id').val(temp_id);
        var title = $("#serviceFileTitle_" + temp_id).val();
        $('#tempserviceFileTitle').val(title);
        $('#tempserviceFileEditModal').modal('show');
    }

    //function to temporarily edit the service file description
    function temp_submit_service_file() {
        var temp_id = $('#temp_service_file_id').val();
        var title = $("#tempserviceFileTitle").val();
        $("#serviceFileTitle_" + temp_id).val(title);
        $("#serviceFile_" + temp_id + "_img_title span").html(title);
        $("#serviceFile_" + temp_id + "_img_title span").attr('title', title);
        $('#tempserviceFileEditModal').modal('hide');
    }

    //function to show confirm modal to  delete temporarily added service file
    function temp_service_file_delete(file_id) {
        if (file_id > 0) {
            $('#tempDeleteserviceFileId').val(file_id);
            $('#tempDeleteserviceFileModal').modal('show');
        }
    }

    //function to delete temporarily added service file
    function temp_service_file_delete_confirm() {
        var temp_id = $('#tempDeleteserviceFileId').val();
        if (temp_id > 0) {
            $("#serviceFile_" + temp_id).val('');
            $("#serviceFileTitle_" + temp_id).val('');
            $("#serviceFile_" + temp_id + "_img_container").html('');
            $("#serviceFile_" + temp_id + "_img_container").hide();
            $('#tempDeleteserviceFileId').val('');
            $('#tempDeleteserviceFileModal').modal('hide');
        }
    }
</script>