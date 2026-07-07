<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Service extends CO_Panel_Controller
{

    function __construct()
    {
        parent::__construct();
        //loading models
        $this->load->model('Contact_model', 'contact_model');
        $this->load->model('Service_model', 'service_model');
        $this->load->model('Service_file_model', 'service_file_model');
        $this->load->model('Service_file_description_model', 'service_file_description_model');
        $this->load->model('Language_model', 'language_model');
        $this->load->model('Bio_model', 'bio_model');
        $this->load->model('Profile_model', 'profile_model');
        $this->load->model('Country_model', 'country_model');
        $this->load->model('Service_category_model', 'service_category_model');
        $this->load->model('Service_additional_info_model', 'service_additional_info_model');

        //loading helpers 
        $this->load->helper('file_upload');
        $this->load->helper('image_upload');
        //declaring variables
        $this->data['fileserviceError'] = '';
        $this->data['fileserviceLargeError'] = '';
        $this->data['serviceDocumentError'] = '';
        $this->data['serviceCoverImgError'] = '';
        $this->data['serviceBackCoverImgError'] = '';
        //configuration
        $controller_config = array();
        $controller_config['disable_pr_title'] = true;
        $controller_config['disable_pr_slugtitle'] = FALSE;
        $controller_config['disable_pr_languages'] = FALSE;
        $controller_config['disable_pr_subtitle'] = false;
        $controller_config['disable_pr_short_desc'] = FALSE;
        $controller_config['disable_pr_additonal_info'] = false;
        $controller_config['disable_pr_cover_img'] = FALSE;
        $controller_config['disable_pr_back_cover_img'] = True;
        $controller_config['disable_pr_document'] = True;
        $controller_config['disable_pr_images'] = FALSE;
        $controller_config['disable_pr_img_languages'] = TRUE;
        $controller_config['disable_pr_img_file_description'] = false;
        $controller_config['disable_pr_img_file_lg'] = FALSE;
        $controller_config['disable_pr_sku'] = TRUE;
        $controller_config['disable_pr_author'] = TRUE;
        $controller_config['disable_pr_additonal_info_city'] = true;

        $controller_config['disable_pr_status'] = FALSE; 
        $this->data['controller_config'] = $controller_config;
    }

    public function index()
    {
        redirect('panel/service/all');
    }

    public function all()
    {
        unset($_SESSION['success']);
        unset($_SESSION['error']);

        // echo"<pre>";print_r($_POST);exit;
        //service list view
        // echo"<pre>";print_r($categories);exit;
        $filter = array();
        $filter['language_id'] = 1;
        $this->form_validation->set_rules('filterserviceCreatedAt', 'created_at', 'trim');
        $this->form_validation->set_rules('filterserviceTitle', 'title', 'trim');
        if ($this->form_validation->run() === TRUE) {
            //filter the result based on search
            $filter['service_title'] = $this->input->post('filterserviceTitle');
            $service_created_at = $this->input->post('filterserviceCreatedAt');
            if ($this->input->post('filterserviceStatus')) {
                $filter['active'] = $this->input->post('filterserviceStatus') == 'Y' ? 1 : '';
            }
            if ($service_created_at != '') {
                $filterserviceCreatedAt = explode('-', $service_created_at);
                if (!empty($filterserviceCreatedAt[0])) {
                    $filterserviceCreatedAt[0] = str_replace('/', '-', $filterserviceCreatedAt[0]);
                    $filter['from_created_at'] = strtotime($filterserviceCreatedAt[0]);
                }
                if (!empty($filterserviceCreatedAt[1])) {
                    $filterserviceCreatedAt[1] = str_replace('/', '-', $filterserviceCreatedAt[1]);
                    $filter['to_created_at'] = strtotime($filterserviceCreatedAt[1]);
                }
            }
        }
        // echo "<pre>";
        // print_r($filter);
        // exit;
        $services = $this->service_model->get_all_service($filter);
        $this->data['active_menu'] = 'service';
        $this->data['services'] = $services;

        $this->data['site_content'] = 'service';
        $this->load->view('panel/content', $this->data);
    }

    public function add($lang = 1)
    {
        //    echo '<pre>';
        //    print_r($_POST);
        //    exit;

        //add service



        $current_language = $this->language_model->get_language($lang);
        $filter = array();
        $filter['status'] = 1;
        $filter['for_site'] = 1;
        $languages = $this->language_model->get_languages($filter);
        $this->form_validation->set_rules('serviceCategory', 'Category', 'trim|required');
        $this->form_validation->set_rules('serviceName', 'name', 'trim|required');

        $service_category = $this->service_category_model->get_all();

        $this->form_validation->set_rules('serviceSlugTitle', 'slug title', 'trim');
        $this->form_validation->set_rules('serviceSubtitle', 'subtitle', 'trim');
        $this->form_validation->set_rules('serviceShortDesc', 'short description', 'trim');
        $this->form_validation->set_rules('serviceDescription', 'description', 'trim');

        if ($this->form_validation->run() === TRUE) {
            //begin in db transaction mode
            $this->db->trans_begin();
            $no_error = TRUE;
            $input_data = array();
            $input_data['sku'] = '';
            $input_data['title'] = $this->input->post('serviceName');
            $input_data['category_id'] = $this->input->post('serviceCategory');
            $input_data['title_slug'] = $this->input->post('serviceSlugTitle');
            $input_data['subtitle'] = $this->input->post('serviceSubtitle');
            $input_data['short_desc'] = $this->input->post('serviceShortDesc');
            $input_data['description'] = $this->input->post('serviceDescription');
               $input_data['additonal_info'] = $this->input->post('serviceAdditonalInfo');
            $input_data['created_at'] = time();
            $input_data['created_by'] = $_SESSION['user_id'];
            $input_data['updated_by'] = '';
            $input_data['updated_at'] = '';
            $input_data['language'] = $lang;
            $input_data['active'] = 1;
            $input_data['note'] = $this->input->post('serviceNote');

            // echo"<pre>";print_r($input_data);exit;

            $config = array();
            $config['upload_path'] = 'assets/uploads/service';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_PR_IMG_FILE_SIZE');
            // $config['max_width'] = 400;
            // $config['max_height'] = 400;
            if (!empty($_FILES['serviceCoverImg']) && $_FILES['serviceCoverImg']['error'] == 0) {
                $file_info = array('field_name' => 'serviceCoverImg', 'file' => &$_FILES['serviceCoverImg']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $file_name = $upload_result['file_name'];
                    $input_data['cover_img'] = $file_name;
                } else {
                    $this->data['serviceCoverImgError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            } else {
                $no_error = TRUE;
            }

            $config = array();
            $config['upload_path'] = 'assets/uploads/service';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_PR_IMG_FILE_SIZE');
            // $config['max_width'] = 400;
            // $config['max_height'] = 400;
            if (!empty($_FILES['serviceBackCoverImg']) && $_FILES['serviceBackCoverImg']['error'] == 0) {
                $file_info = array('field_name' => 'serviceBackCoverImg', 'file' => &$_FILES['serviceBackCoverImg']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $file_name = $upload_result['file_name'];
                    $input_data['additional_img'] = $file_name;
                } else {
                    $this->data['serviceBackCoverImgError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            } else {
                $no_error = TRUE;
            }


            if ($no_error == true) {
                $id = $this->service_model->add($input_data);
            }
            if ($id > 0) {


                $file_count = $this->input->post('serviceFilesCount');
                if ($file_count > 0) {
                    $config = array();
                    $config['upload_path'] = 'assets/uploads/service';
                    $config['allowed_types'] = 'png|jpeg|jpg';
                    $config['encrypt_name'] = TRUE;
                    $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
                    for ($i = 1; $i <= $file_count; $i++) {
                        if (!empty($_FILES['serviceFile_' . $i]) && $_FILES['serviceFile_' . $i]['error'] == 0) {
                            $file_info = array('field_name' => 'serviceFile_' . $i, 'file' => &$_FILES['serviceFile_' . $i]);
                            $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                            if (!$upload_result['error']) {
                                $file_name = $upload_result['file_name'];
                                $input_data = array();
                                $input_data['service_id'] = $id;
                                $input_data['file'] = $file_name;
                                $input_data['file_for'] = "IG";
                                $input_data['file_type'] = "I";
                                $input_data['created_at'] = time();
                                $input_data['created_by'] = $_SESSION['user_id'];
                                $input_data['active'] = 1;
                                // echo '<pre>';print_r($input_data);exit;
                                $file_id = $this->service_file_model->add($input_data);
                                if ($file_id > 0) {
                                    $input_data = array();
                                    $input_data['title'] = $this->input->post('serviceFileTitle_' . $i);
                                    $input_data['file_id'] = $file_id;
                                    $input_data['language'] = $lang;
                                    $input_data['created_at'] = time();
                                    $input_data['created_by'] = $_SESSION['user_id'];
                                    $input_data['active'] = 1;
                                    $this->service_file_description_model->add($input_data);
                                }
                            }
                        }
                    }
                }

                //upload document files
                // $config = array();
                // $config['upload_path'] = 'assets/uploads/document';
                // $config['allowed_types'] = 'pdf';
                // $config['encrypt_name'] = TRUE;
                // $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
                // if (!empty($_FILES['serviceDocumentFile']['name'][0])) {
                //     $file_count = count($_FILES['serviceDocumentFile']['name']);
                //     for ($i = 0; $i < $file_count; $i++) {
                //         $_FILES['documentFile']['name'] = &$_FILES['serviceDocumentFile']['name'][$i];
                //         $_FILES['documentFile']['type'] = &$_FILES['serviceDocumentFile']['type'][$i];
                //         $_FILES['documentFile']['tmp_name'] = &$_FILES['serviceDocumentFile']['tmp_name'][$i];
                //         $_FILES['documentFile']['error'] = &$_FILES['serviceDocumentFile']['error'][$i];
                //         $_FILES['documentFile']['size'] = &$_FILES['serviceDocumentFile']['size'][$i];
                //         $file_info = array('field_name' => 'documentFile', 'file' => &$_FILES['documentFile']);
                //         $upload_result = file_upload($file_info, $config);

                //         if (!$upload_result['error']) {
                //             $file_name = $upload_result['file_name'];
                //             $input_data = array();
                //             $input_data['service_id'] = $id;
                //             $input_data['file'] = $file_name;
                //             $input_data['file_for'] = "O";
                //             $input_data['file_type'] = "O";
                //             $input_data['created_at'] = time();
                //             $input_data['created_by'] = $_SESSION['user_id'];
                //             $input_data['active'] = 1;
                //             $file_id = $this->service_file_model->add($input_data);
                //             if ($file_id > 0) {
                //                 $input_data = array();
                //                 $input_data['title'] = 'Document';
                //                 $input_data['file_id'] = $file_id;
                //                 $input_data['language'] = $lang;
                //                 $input_data['created_at'] = time();
                //                 $input_data['created_by'] = $_SESSION['user_id'];
                //                 $input_data['active'] = 1;
                //                 $this->service_file_description_model->add($input_data);
                //             }
                //         } else {
                //             echo $upload_result['error_msg'];
                //             exit;
                //         }
                //     }
                // }

                $config = array();
                $config['upload_path'] = 'assets/uploads/document';
                $config['allowed_types'] = 'pdf';
                $config['encrypt_name'] = TRUE;
                $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');

                // Initialize error array
                $serviceDocumentError = array();

                if (!empty($_FILES['serviceDocumentFile']['name'][0])) {
                    $file_count = count($_FILES['serviceDocumentFile']['name']);
                    for ($i = 0; $i < $file_count; $i++) {
                        $_FILES['documentFile']['name'] = &$_FILES['serviceDocumentFile']['name'][$i];
                        $_FILES['documentFile']['type'] = &$_FILES['serviceDocumentFile']['type'][$i];
                        $_FILES['documentFile']['tmp_name'] = &$_FILES['serviceDocumentFile']['tmp_name'][$i];
                        $_FILES['documentFile']['error'] = &$_FILES['serviceDocumentFile']['error'][$i];
                        $_FILES['documentFile']['size'] = &$_FILES['serviceDocumentFile']['size'][$i];

                        $file_info = array('field_name' => 'documentFile', 'file' => &$_FILES['documentFile']);
                        $upload_result = file_upload($file_info, $config);

                        if (!$upload_result['error']) {
                            $file_name = $upload_result['file_name'];
                            $input_data = array(
                                'service_id' => $id,
                                'file'        => $file_name,
                                'file_for'    => "O",
                                'file_type'   => "O",
                                'created_at'  => time(),
                                'created_by'  => $_SESSION['user_id'],
                                'active'      => 1
                            );
                            $file_id = $this->service_file_model->add($input_data);

                            if ($file_id > 0) {
                                $input_data = array(
                                    'title'      => 'Document',
                                    'file_id'    => $file_id,
                                    'language'   => $lang,
                                    'created_at' => time(),
                                    'created_by' => $_SESSION['user_id'],
                                    'active'     => 1
                                );
                                $this->service_file_description_model->add($input_data);
                            }
                        } else {
                            // Define error handler if not already defined
                            if (!function_exists('getUploadErrorMessage')) {
                                function getUploadErrorMessage($error_code)
                                {
                                    switch ($error_code) {
                                        case UPLOAD_ERR_OK:
                                            return 'There is no error, the file uploaded successfully.';
                                        case UPLOAD_ERR_INI_SIZE:
                                            return 'The uploaded file exceeds the maximum allowed size. Maximum size is ' . config_item('MAX_IMG_FILE_SIZE_MSG');
                                        case UPLOAD_ERR_FORM_SIZE:
                                            return 'The uploaded file exceeds the maximum size specified in the form.';
                                        case UPLOAD_ERR_PARTIAL:
                                            return 'The uploaded file was only partially uploaded.';
                                        case UPLOAD_ERR_NO_FILE:
                                            return 'No file was uploaded.';
                                        case UPLOAD_ERR_NO_TMP_DIR:
                                            return 'Missing a temporary folder.';
                                        case UPLOAD_ERR_CANT_WRITE:
                                            return 'Failed to write file to disk.';
                                        case UPLOAD_ERR_EXTENSION:
                                            return 'File upload stopped by a PHP extension.';
                                        default:
                                            return 'Unknown upload error.';
                                    }
                                }
                            }

                            // Store error for this file
                            $serviceDocumentError[] = array(
                                'file_name'     => $_FILES['documentFile']['name'],
                                'error_message' => getUploadErrorMessage($_FILES['documentFile']['error'])
                            );

                            $this->data['serviceDocumentError'] = $serviceDocumentError;
                            $no_error = FALSE;
                        }
                    }
                } else {
                    $no_error = TRUE;
                }

                if ($id && !empty($_POST['cityName']) && !empty($_POST['percentage'])) {
                    $cityNames = $_POST['cityName'];
                    $percentages = $_POST['percentage'];

                    $count = count($cityNames);

                    for ($i = 0; $i < $count; $i++) {
                        if (empty($cityNames[$i]) || empty($percentages[$i])) {
                            continue;
                        }

                        $new_input = array();
                        $new_input['service_id'] = $id;
                        $new_input['language'] = $current_language->id;
                        $new_input['title'] = $cityNames[$i];
                        $new_input['count'] = (int)$percentages[$i];
                        $new_input['created_at'] = time();
                        $new_input['created_by'] = $_SESSION['user_id'];

                        // Make sure this is INSERT, not UPDATE
                        $this->service_additional_info_model->add($new_input);
                    }
                }
            } else {
                $no_error = FALSE;
            }
            if ($this->db->trans_status() === FALSE || $no_error == FALSE) {
                //db transaction rollback
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Something went wrong, Please try again.');
            } else {
                //db transaction commit
                $this->db->trans_commit();
                $this->session->set_flashdata('success', 'Saved successfully.');
                redirect('panel/service/all', 'refresh');
            }
        }
        $service_category = $this->service_category_model->get_all();

        $this->data['service_category'] = $service_category;

        // echo '<pre>';
        // print_r($service_category);
        // exit;

        $this->data['current_language'] = $current_language;
        $this->data['languages'] = $languages;
        $this->data['active_menu'] = 'service';
        $this->data['site_content'] = 'add_service';
        $this->load->view('panel/content', $this->data);
    }

    public function ajax_add_service_file($id, $lang = 1)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        //ajax add service file
        $service = $this->service_model->get($id);
        $current_language = $this->language_model->get_language($lang);
        if (!$current_language || !$service || $id < 0 || $lang < 0) {
            echo 'Something went wrong, Please try again.';
        } else if (!empty($_FILES['serviceFileUpdateBrowse'])) {
            $config = array();
            $config['upload_path'] = 'assets/uploads/service';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
            if (!empty($_FILES['serviceFileUpdateBrowse']) && $_FILES['serviceFileUpdateBrowse']['error'] == 0) {
                $file_info = array('field_name' => 'serviceFileUpdateBrowse', 'file' => &$_FILES['serviceFileUpdateBrowse']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if ($upload_result['error']) {
                    echo $upload_result['error_msg'];
                } else {
                    $file_name = $upload_result['file_name'];
                    $input_data = array();
                    $input_data['service_id'] = $id;
                    $input_data['file'] = $file_name;
                    $input_data['file_for'] = "IG";
                    $input_data['file_type'] = "I";
                    $input_data['created_at'] = time();
                    $input_data['created_by'] = $_SESSION['user_id'];
                    $input_data['active'] = 1;
                    $file_id = $this->service_file_model->add($input_data);
                    $title = $this->input->post('serviceFileUpdateTitle');
                    $input_data = array();
                    $input_data['title'] = $title;
                    if ($this->service_file_description_model->get_file_description($file_id, $lang)) {
                        $input_data['updated_at'] = time();
                        $input_data['updated_by'] = $_SESSION['user_id'];
                        $input_data['active'] = 1;
                        $this->service_file_description_model->update($input_data, $file_id, $lang);
                    } else {
                        $input_data['file_id'] = $file_id;
                        $input_data['language'] = $lang;
                        $input_data['created_at'] = time();
                        $input_data['created_by'] = $_SESSION['user_id'];
                        $input_data['active'] = 1;
                        $this->service_file_description_model->add($input_data);
                    }
                    echo TRUE;
                }
            }
        } else {
            echo 'File required.';
        }
    }

    public function ajax_get_service_files()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        //ajax get all service files
        $id = $this->input->post('service_id');
        $lang = $this->input->post('language_id');
        $service_images = $this->service_file_model->get_files(array('service_id' => $id, 'file_for' => 'IG', 'file_type' => 'I', 'active' => 1, 'language' => $lang));
        $this->data['service_images'] = $service_images;
        $this->load->view('panel/ajax/ajax_service_files.php', $this->data);
    }

    public function edit($id, $lang = 1)
    {

        // echo '<pre>';
        // print_r($_POST);
        // exit;

        if (!$id) {
            redirect('panel/service/all', 'refresh');
        }

        $filter = array();
        $filter['status'] = 1;
        $filter['for_site'] = 1;
        $languages = $this->language_model->get_languages($filter);
        $service_images = $this->service_file_model->get_files(array('service_id' => $id, 'file_for' => 'IG', 'file_type' => 'I', 'active' => 1, 'language' => $lang));
        $service_documents = $this->service_file_model->get_files(array('service_id' => $id, 'file_for' => 'O', 'file_type' => 'O', 'active' => 1, 'language' => $lang));
        $this->data['service_images'] = $service_images;
        $this->data['service_documents'] = $service_documents;
        $this->data['service_additional_info'] = $this->service_additional_info_model->get_by_service_id($id, $lang);
        // echo '<pre>';print_r( $this->data['service_additional_info']);exit;
        $current_language = $this->language_model->get_language($lang);

        $service = $this->service_model->get($id);
        $filter = array();

        $this->form_validation->set_rules('serviceName', 'Name', 'trim|required');
        $this->form_validation->set_rules('serviceSlugTitle', 'slug title', 'trim');
        $this->form_validation->set_rules('serviceSubtitle', 'Subtitle', 'trim');
        $this->form_validation->set_rules('serviceShortDesc', 'Short Description', 'trim');
        $this->form_validation->set_rules('serviceDescription', ' Description', 'trim');
        $this->form_validation->set_rules('serviceCategory', 'Category', 'trim|required');
        $this->form_validation->set_rules('serviceSeoTitle', 'seo title', 'trim|min_length[3]|max_length[60]');
        $this->form_validation->set_rules('serviceSeoMetaKeywords', 'meta keywords', 'trim|min_length[3]|max_length[160]');
        $this->form_validation->set_rules('serviceSeoMetaDescription', 'meta description', 'trim|min_length[3]|max_length[160]');
        $this->form_validation->set_rules('serviceSeoCanonicalUrl', 'canonical url', 'trim');
        // $this->form_validation->set_rules('serviceHomeDisplay', 'home_display', 'trim');
        //print_r($_POST);
        //exit;
        if ($this->form_validation->run() === TRUE) {
            //begin in db transaction mode
            $this->db->trans_begin();
            $no_error = TRUE;
            $input_data = array();
            $input_data['title'] = $this->input->post('serviceName');
            // $input_data['title'] = $this->input->post('serviceTitle');
            $input_data['title_slug'] = $this->input->post('serviceSlugTitle');
            $input_data['subtitle'] = $this->input->post('serviceSubtitle');
            $input_data['short_desc'] = $this->input->post('serviceShortDesc');
            $input_data['description'] = $this->input->post('serviceDescription');
            $input_data['category_id'] = $this->input->post('serviceCategory');
              $input_data['additonal_info'] = $this->input->post('serviceAdditonalInfo');
            $input_data['note'] = $this->input->post('serviceNote');

            if (isset($_POST['serviceStatus'])) {
                if ($_POST['serviceStatus'] == 'Y') {
                    $service_status = 1;
                } else {
                    $service_status = 0;
                }
            }
            $input_data['language'] = $lang;
            $input_data['active'] = $service_status;
            $config = array();

            $config['upload_path'] = 'assets/uploads/service';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_PR_IMG_FILE_SIZE');
            // $config['max_width'] = 400;
            // $config['max_height'] = 400;
            if (!empty($_FILES['serviceCoverImg']) && $_FILES['serviceCoverImg']['error'] == 0) {
                $file_info = array('field_name' => 'serviceCoverImg', 'file' => &$_FILES['serviceCoverImg']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $file_name = $upload_result['file_name'];
                    $input_data['cover_img'] = $file_name;
                    if (file_exists('./assets/uploads/service/' . $service->cover_img) && !empty($service->cover_img)) {
                        unlink('./assets/uploads/service/' . $service->cover_img);
                        unlink('./assets/uploads/service/thumb_' . $service->cover_img);
                    }
                } else {
                    $this->data['serviceCoverImgError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }

            $config = array();
            $config['upload_path'] = 'assets/uploads/service';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_PR_IMG_FILE_SIZE');
            // $config['max_width'] = 400;
            // $config['max_height'] = 400;
            if (!empty($_FILES['serviceBackCoverImg']) && $_FILES['serviceBackCoverImg']['error'] == 0) {
                $file_info = array('field_name' => 'serviceBackCoverImg', 'file' => &$_FILES['serviceBackCoverImg']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $file_name = $upload_result['file_name'];
                    $input_data['additional_img'] = $file_name;
                } else {
                    $this->data['serviceBackCoverImgError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }

            $input_data['seo_title'] = $this->input->post('serviceSeoTitle');
            $input_data['seo_meta_keywords'] = $this->input->post('serviceSeoMetaKeywords');
            $input_data['seo_meta_description'] = $this->input->post('serviceSeoMetaDescription');
            $input_data['seo_canonical_url'] = $this->input->post('serviceSeoCanonicalUrl');
            if ($no_error == true) {
                if ($service) {
                    $input_data['updated_by'] = time();
                    $input_data['updated_at'] = $_SESSION['user_id'];
                    $this->service_model->update($input_data, $service->id);
                } else {
                    $input_data['created_at'] = time();
                    $input_data['created_by'] = $_SESSION['user_id'];
                    $this->service_model->add($input_data);
                }
            }
            if ($id > 0) {

                $file_count = $this->input->post('serviceFilesCount');
                if ($file_count > 0) {
                    $config = array();
                    $config['upload_path'] = 'assets/uploads/service';
                    $config['allowed_types'] = 'png|jpeg|jpg';
                    $config['encrypt_name'] = TRUE;
                    $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
                    for ($i = 1; $i <= $file_count; $i++) {
                        if (!empty($_FILES['serviceFile_' . $i]) && $_FILES['serviceFile_' . $i]['error'] == 0) {
                            $file_info = array('field_name' => 'serviceFile_' . $i, 'file' => &$_FILES['serviceFile_' . $i]);
                            $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                            if (!$upload_result['error']) {
                                $file_name = $upload_result['file_name'];
                                $input_data = array();
                                $input_data['service_id'] = $id;
                                $input_data['file'] = $file_name;
                                $input_data['file_for'] = "IG";
                                $input_data['file_type'] = "I";
                                $input_data['created_at'] = time();
                                $input_data['created_by'] = $_SESSION['user_id'];
                                $input_data['active'] = 1;
                                $file_id = $this->service_file_model->add($input_data);
                                if ($file_id > 0) {
                                    $input_data = array();
                                    $input_data['title'] = $this->input->post('serviceFileTitle_' . $i);
                                    $input_data['file_id'] = $file_id;
                                    $input_data['created_at'] = time();
                                    $input_data['created_by'] = $_SESSION['user_id'];
                                    $input_data['active'] = 1;
                                    $this->service_file_description_model->add($input_data);
                                }
                            }
                        }
                    }
                }
                //upload document files
                // $config = array();
                // $config['upload_path'] = 'assets/uploads/document';
                // $config['allowed_types'] = 'pdf';
                // $config['encrypt_name'] = TRUE;
                // $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
                // if (!empty($_FILES['serviceDocumentFile']['name'][0])) {
                //     $file_count = count($_FILES['serviceDocumentFile']['name']);
                //     for ($i = 0; $i < $file_count; $i++) {
                //         $_FILES['documentFile']['name'] = &$_FILES['serviceDocumentFile']['name'][$i];
                //         $_FILES['documentFile']['type'] = &$_FILES['serviceDocumentFile']['type'][$i];
                //         $_FILES['documentFile']['tmp_name'] = &$_FILES['serviceDocumentFile']['tmp_name'][$i];
                //         $_FILES['documentFile']['error'] = &$_FILES['serviceDocumentFile']['error'][$i];
                //         $_FILES['documentFile']['size'] = &$_FILES['serviceDocumentFile']['size'][$i];
                //         $file_info = array('field_name' => 'documentFile', 'file' => &$_FILES['documentFile']);
                //         $upload_result = file_upload($file_info, $config);
                //         if (!$upload_result['error']) {
                //             $file_name = $upload_result['file_name'];
                //             $input_data = array();
                //             $input_data['service_id'] = $id;
                //             $input_data['file'] = $file_name;
                //             $input_data['file_for'] = "O";
                //             $input_data['file_type'] = "O";
                //             $input_data['created_at'] = time();
                //             $input_data['created_by'] = $_SESSION['user_id'];
                //             $input_data['active'] = 1;
                //             $file_id = $this->service_file_model->add($input_data);
                //             if ($file_id > 0) {
                //                 $input_data = array();
                //                 $input_data['title'] = 'Document';
                //                 $input_data['file_id'] = $file_id;
                //                 $input_data['language'] = $lang;
                //                 $input_data['created_at'] = time();
                //                 $input_data['created_by'] = $_SESSION['user_id'];
                //                 $input_data['active'] = 1;
                //                 $this->service_file_description_model->add($input_data);
                //             }
                //         } else {
                //             echo $upload_result['error_msg'];
                //             exit;
                //         }
                //     }
                // }

                $config = array();
                $config['upload_path'] = 'assets/uploads/document';
                $config['allowed_types'] = 'pdf';
                $config['encrypt_name'] = TRUE;
                $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');

                // Initialize error array
                $serviceDocumentError = array();

                if (!empty($_FILES['serviceDocumentFile']['name'][0])) {
                    $file_count = count($_FILES['serviceDocumentFile']['name']);
                    for ($i = 0; $i < $file_count; $i++) {
                        $_FILES['documentFile']['name'] = &$_FILES['serviceDocumentFile']['name'][$i];
                        $_FILES['documentFile']['type'] = &$_FILES['serviceDocumentFile']['type'][$i];
                        $_FILES['documentFile']['tmp_name'] = &$_FILES['serviceDocumentFile']['tmp_name'][$i];
                        $_FILES['documentFile']['error'] = &$_FILES['serviceDocumentFile']['error'][$i];
                        $_FILES['documentFile']['size'] = &$_FILES['serviceDocumentFile']['size'][$i];

                        $file_info = array('field_name' => 'documentFile', 'file' => &$_FILES['documentFile']);
                        $upload_result = file_upload($file_info, $config);

                        if (!$upload_result['error']) {
                            $file_name = $upload_result['file_name'];
                            $input_data = array(
                                'service_id' => $id,
                                'file'        => $file_name,
                                'file_for'    => "O",
                                'file_type'   => "O",
                                'created_at'  => time(),
                                'created_by'  => $_SESSION['user_id'],
                                'active'      => 1
                            );
                            $file_id = $this->service_file_model->add($input_data);

                            if ($file_id > 0) {
                                $input_data = array(
                                    'title'      => 'Document',
                                    'file_id'    => $file_id,
                                    'language'   => $lang,
                                    'created_at' => time(),
                                    'created_by' => $_SESSION['user_id'],
                                    'active'     => 1
                                );
                                $this->service_file_description_model->add($input_data);
                            }
                        } else {
                            // Define error handler if not already defined
                            if (!function_exists('getUploadErrorMessage')) {
                                function getUploadErrorMessage($error_code)
                                {
                                    switch ($error_code) {
                                        case UPLOAD_ERR_OK:
                                            return 'There is no error, the file uploaded successfully.';
                                        case UPLOAD_ERR_INI_SIZE:
                                            return 'The uploaded file exceeds the maximum allowed size. Maximum size is ' . config_item('MAX_IMG_FILE_SIZE_MSG');
                                        case UPLOAD_ERR_FORM_SIZE:
                                            return 'The uploaded file exceeds the maximum size specified in the form.';
                                        case UPLOAD_ERR_PARTIAL:
                                            return 'The uploaded file was only partially uploaded.';
                                        case UPLOAD_ERR_NO_FILE:
                                            return 'No file was uploaded.';
                                        case UPLOAD_ERR_NO_TMP_DIR:
                                            return 'Missing a temporary folder.';
                                        case UPLOAD_ERR_CANT_WRITE:
                                            return 'Failed to write file to disk.';
                                        case UPLOAD_ERR_EXTENSION:
                                            return 'File upload stopped by a PHP extension.';
                                        default:
                                            return 'Unknown upload error.';
                                    }
                                }
                            }

                            // Store error for this file
                            $serviceDocumentError[] = array(
                                'file_name'     => $_FILES['documentFile']['name'],
                                'error_message' => getUploadErrorMessage($_FILES['documentFile']['error'])
                            );

                            $this->data['serviceDocumentError'] = $serviceDocumentError;
                            $no_error = FALSE;
                        }
                    }
                }

                if ($id && !empty($_POST['cityName']) && !empty($_POST['percentage']) && !empty($_POST['record_id'])) {
                    $cityNames = $_POST['cityName'];
                    $percentages = $_POST['percentage'];
                    $recordIds = $_POST['record_id'];

                    $count = count($cityNames);

                    for ($i = 0; $i < $count; $i++) {
                        if (empty($cityNames[$i]) || empty($percentages[$i])) {
                            continue;
                        }

                        $new_input = array(
                            'service_id' => $id,
                            'language' => $current_language->id,
                            'title' => $cityNames[$i],
                            'count' => (int)$percentages[$i],
                            'updated_at' => time(),
                            'updated_by' => $_SESSION['user_id']
                        );

                        if ($recordIds[$i] === 'new') {
                            // New record
                            $new_input['created_at'] = time();
                            $new_input['created_by'] = $_SESSION['user_id'];
                            $this->service_additional_info_model->add($new_input);
                        } else {
                            // Update existing record
                            $this->service_additional_info_model->update($recordIds[$i], $new_input);
                        }
                    }
                }
            } 
            if ($this->db->trans_status() === FALSE || $no_error == FALSE) {
                //db transaction rollback
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Something went wrong, Please try again.');
            } else {
                //db transaction commit
                $this->db->trans_commit();
                $this->session->set_flashdata('success', 'Saved successfully.');
                redirect('panel/service/all', 'refresh');
            }
        }
        $current_language = $this->language_model->get_language($lang);
        $this->data['current_language'] = $current_language;

        $service_category = $this->service_category_model->get_all();

        $this->data['service_category'] = $service_category;


        // echo '<pre>';
        // print_r($service);
        // exit;

        $this->data['id'] = $id;
        $this->data['lang'] = $lang;
        $this->data['languages'] = $languages;
        $this->data['service'] = $service;
        $this->data['active_menu'] = 'service';
        $this->data['site_content'] = 'edit_service';
        $this->load->view('panel/content', $this->data);
    }

    public function delete_service_document($id, $file_id, $lang = 1)
    {
        $filter = array();
        $filter['file_id'] = $file_id;
        $filter['service_id'] = $id;
        $file_info = $this->service_file_model->get_file($filter);
        if ($file_info) {
            if ($file_info->file_type == 'O') {
                if (file_exists('./assets/uploads/document/' . $file_info->file) && !empty($file_info->file)) {
                    unlink('./assets/uploads/document/' . $file_info->file);
                }
            }
            $this->service_file_model->delete_file($file_id);
            $this->service_file_description_model->delete_file_description($file_id, $lang);
            $this->session->set_flashdata('success', 'Document deleted successfully.');
        }
        redirect('panel/service/edit/' . $id . '/' . $lang, 'refresh');
    }

    public function edit_file($id, $file_id, $lang = 1)
    {
        $service = $this->service_model->get($id);
        $current_language = $this->language_model->get_language($lang);
        $service_file = $this->service_file_model->get_service_files($file_id);
        $filter = array();
        $filter['status'] = 1;
        $filter['for_site'] = 1;
        $languages = $this->language_model->get_languages($filter);
        if (!$current_language || !$service_file || !$service || $id < 0 || $file_id < 0) {
            redirect('panel/service/all', 'refresh');
        }
        $file_desc_languages = $this->service_file_description_model->get_languages($file_id);
        $service_file_desc = $this->service_file_description_model->get_file_description($file_id, $lang);
        $this->form_validation->set_rules('fileTitle', 'Title', 'trim');
        $this->form_validation->set_rules('fileDescription', 'Description', 'trim');
        if ($this->form_validation->run() === TRUE) {
            $input_data = array();
            $input_data['file_id'] = $service_file->id;
            $input_data['title'] = $this->input->post('fileTitle');
            $input_data['description'] = $this->input->post('fileDescription');
            $input_data['language'] = $lang;
            $input_data['active'] = 1;
            if ($service_file_desc) {
                $input_data['updated_at'] = time();
                $input_data['updated_by'] = $_SESSION['user_id'];
                $this->service_file_description_model->update($input_data, $service_file_desc->id);
            } else {
                $input_data['created_at'] = time();
                $input_data['created_by'] = $_SESSION['user_id'];
                $this->service_file_description_model->add($input_data);
            }
            $config = array();
            $config['upload_path'] = 'assets/uploads/service';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
            if (!empty($_FILES['fileservice']) && $_FILES['fileservice']['error'] == 0) {
                $file_info = array('field_name' => 'fileservice', 'file' => &$_FILES['fileservice']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $file_name = $upload_result['file_name'];
                    $input_data = array();
                    $input_data['file'] = $file_name;
                    if (file_exists('./assets/uploads/service/' . $service_file->file) && !empty($service_file->file)) {
                        unlink('./assets/uploads/service/' . $service_file->file);
                        unlink('./assets/uploads/service/thumb_' . $service_file->file);
                    }
                    $this->service_file_model->update($input_data, $service_file->id);
                } else {
                    $this->data['fileserviceError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }
            $config = array();
            $config['upload_path'] = 'assets/uploads/service';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
            if (!empty($_FILES['fileserviceLarge']) && $_FILES['fileserviceLarge']['error'] == 0) {
                $file_info = array('field_name' => 'fileserviceLarge', 'file' => &$_FILES['fileserviceLarge']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $file_name = $upload_result['file_name'];
                    $input_data = array();
                    $input_data['file_lg'] = $file_name;
                    if (file_exists('./assets/uploads/service/' . $service_file->file_lg) && !empty($service_file->file_lg)) {
                        unlink('./assets/uploads/service/' . $service_file->file_lg);
                        unlink('./assets/uploads/service/thumb_' . $service_file->file_lg);
                    }
                    $this->service_file_model->update($input_data, $service_file->id);
                } else {
                    $this->data['fileserviceLargeError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }
            $this->session->set_flashdata('success', 'Saved successfully.');
            redirect('panel/service/edit_file/' . $service->id . '/' . $service_file->id . '/' . $current_language->id, 'refresh');
        }
        $this->data['current_language'] = $current_language;
        $this->data['file_desc_languages'] = is_array($file_desc_languages) ? $file_desc_languages : array();
        $this->data['service_file_desc'] = $service_file_desc;
        $this->data['service'] = $service;
        $this->data['languages'] = $languages;
        $this->data['service_file'] = $service_file;
        $this->data['active_menu'] = 'service';
        $this->data['site_content'] = 'edit_service_file';
        $this->load->view('panel/content', $this->data);
    }

    public function delete_cover_img($id, $lang = '1')
    {
        //edit service based on language
        if ($id > 0 && $lang == '1') {
            $service = $this->service_model->get($id);
        } else if ($id > 0 && $lang > 0) {
            $service = $this->service_model->get_by_parent($id, $lang);
        } else {
            redirect('panel/service/all', 'refresh');
        }
        if (file_exists('./assets/uploads/service/' . $service->cover_img) && !empty($service->cover_img)) {
            unlink('./assets/uploads/service/' . $service->cover_img);
            unlink('./assets/uploads/service/thumb_' . $service->cover_img);
        }
        $input_data['cover_img'] = '';
        $this->service_model->update($input_data, $service->id);
        $this->session->set_flashdata('success', 'Image deleted successfully.');
        redirect('panel/service/edit/' . $id . '/' . $lang, 'refresh');
    }

    public function ajax_delete_service_file($id, $lang = 1)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        //ajax delete_service file
        if ($id > 0 && $lang > 0) {
            $file_id = $this->input->post('deleteserviceFileId');
            $filter = array();
            $filter['file_id'] = $file_id;
            $filter['service_id'] = $id;
            $file_info = $this->service_file_model->get_file($filter);
            if ($file_info) {
                if ($file_info->file_type == 'I') {
                    if (file_exists('./assets/uploads/service/' . $file_info->file) && !empty($file_info->file)) {
                        unlink('./assets/uploads/service/' . $file_info->file);
                        unlink('./assets/uploads/service/thumb_' . $file_info->file);
                    }
                }
                $this->service_file_model->delete_file($file_id);
                $this->service_file_description_model->delete_file_description($file_id, $lang);
                echo TRUE;
            }
        }
    }

    public function delete_service($id)
    {
        $service = $this->service_model->get_service_without_status($id);
        $go_forward = null;

        if ($service) {
            if ($this->service_model->delete_service($id)) {
                $go_forward = true;
            }
        } else {
            $go_forward = false;
        }
        if ($go_forward) {
            $this->session->set_flashdata('success', 'service deleted successfully.');
            redirect('panel/service/all', 'refresh');
        } else {
            $this->session->set_flashdata('error', 'Something went wrong, Please try again.');
        }
    }

    public function ajax_update_service_document_title()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $doc_id = $this->input->post('doc_id');
        $title  = $this->input->post('title');

        if ($doc_id && $title !== '') {
            $update = [
                'title'      => $title,
                'updated_at' => time(),
                'updated_by' => $_SESSION['user_id'],
            ];
            $this->service_file_description_model->update($update, $doc_id);

            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true]));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'error' => 'Invalid input']));
        }
    }

    public function delete_back_cover_img($id, $lang = '1')
    {
        //edit service based on language
        if ($id > 0 && $lang == '1') {
            $service = $this->service_model->get($id);
        } else if ($id > 0 && $lang > 0) {
            $service = $this->service_model->get_by_parent($id, $lang);
        } else {
            redirect('panel/service/all', 'refresh');
        }
        if (file_exists('./assets/uploads/service/' . $service->additional_img) && !empty($service->additional_img)) {
            unlink('./assets/uploads/service/' . $service->additional_img);
            unlink('./assets/uploads/service/thumb_' . $service->additional_img);
        }
        $input_data['additional_img '] = '';
        $this->service_model->update($input_data, $service->id);
        $this->session->set_flashdata('success', 'Image deleted successfully.');
        redirect('panel/service/edit/' . $id . '/' . $lang, 'refresh');
    }
}
