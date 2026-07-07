<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Solution extends CO_Panel_Controller
{

    function __construct()
    {
        parent::__construct();
        //loading models
        $this->load->model('Contact_model', 'contact_model');
        $this->load->model('Solution_model', 'solution_model');
        $this->load->model('Solution_file_model', 'solution_file_model');
        $this->load->model('Solution_file_description_model', 'solution_file_description_model');
        $this->load->model('Language_model', 'language_model');
        $this->load->model('Bio_model', 'bio_model');
        $this->load->model('Profile_model', 'profile_model');
        $this->load->model('Country_model', 'country_model');
        $this->load->model('Solution_category_model', 'solution_category_model');
        $this->load->model('Solution_additional_info_model', 'solution_additional_info_model');

        //loading helpers 
        $this->load->helper('file_upload');
        $this->load->helper('image_upload');
        //declaring variables
        $this->data['filesolutionError'] = '';
        $this->data['filesolutionLargeError'] = '';
        $this->data['solutionDocumentError'] = '';
        $this->data['solutionCoverImgError'] = '';
        $this->data['solutionBackCoverImgError'] = '';
        //configuration
        $controller_config = array();
        $controller_config['disable_pr_title'] = False;
        $controller_config['disable_pr_slugtitle'] = FALSE;
        $controller_config['disable_pr_languages'] = FALSE;
        $controller_config['disable_pr_subtitle'] = TRUE;
        $controller_config['disable_pr_short_desc'] = FALSE;
         $controller_config['disable_pr_video_link'] = FALSE;
        $controller_config['disable_pr_additonal_info'] = False;
        $controller_config['disable_pr_cover_img'] = FALSE;
        $controller_config['disable_pr_back_cover_img'] = TRUE;
        $controller_config['disable_pr_document'] = TRUE;
        $controller_config['disable_pr_images'] = FALSE;
        $controller_config['disable_pr_img_languages'] = TRUE;
        $controller_config['disable_pr_img_file_description'] = TRUE;
        $controller_config['disable_pr_img_file_lg'] = FALSE;
        $controller_config['disable_pr_sku'] = TRUE;
        $controller_config['disable_pr_author'] = TRUE;
        $controller_config['disable_pr_additonal_info_city'] = TRUE;

        $controller_config['disable_pr_status'] = FALSE; 
        $this->data['controller_config'] = $controller_config;
    }

    public function index()
    {
        redirect('panel/solution/all');
    }

   public function all()
{
    unset($_SESSION['success']);
    unset($_SESSION['error']);

    $filter = [];
    $filter['language_id'] = 1;

    if ($this->input->post()) {

        // ✅ Title
        $title = $this->input->post('filtersolutionTitle');
        if (!empty($title)) {
            $filter['title'] = $title;
        }

        // ✅ Category (THIS WAS MISSING)
        $category = $this->input->post('filtersolutionCategory');
        if (!empty($category)) {
            $filter['category_id'] = $category;
        }

        // ✅ Status (FIXED NAME)
        $status = $this->input->post('filtersolutiontatus');
        if ($status !== '') {
            $filter['active'] = ($status == 'Y') ? 1 : 0;
        }

        // ✅ Date filter (optional)
        $created = $this->input->post('filtersolutionCreatedAt');
        if (!empty($created)) {
            $dates = explode('-', $created);

            if (!empty($dates[0])) {
                $filter['from_created_at'] = strtotime(str_replace('/', '-', trim($dates[0])));
            }

            if (!empty($dates[1])) {
                $filter['to_created_at'] = strtotime(str_replace('/', '-', trim($dates[1])));
            }
        }
    }

    $this->data['categories'] = $this->solution_category_model->get_all(); // if needed
    $this->data['solutions']  = $this->solution_model->get_all_solution($filter);

    $this->data['active_menu'] = 'solution';
    $this->data['site_content'] = 'solution';

    $this->load->view('panel/content', $this->data);
}

public function add($lang = 1)
{
    // Load language
    $current_language = $this->language_model->get_language($lang);

    $filter = ['status'=>1,'for_site'=>1];
    $languages = $this->language_model->get_languages($filter);

    // Validation
    $this->form_validation->set_rules('solutionCategory','Category','trim|required');
    $this->form_validation->set_rules('solutionTitle','Title','trim|required');
    $this->form_validation->set_rules('solutionSlugTitle','Slug Title','trim');
    $this->form_validation->set_rules('solutionSubtitle','Subtitle','trim');
    $this->form_validation->set_rules('solutionShortDesc','Short Description','trim');
    $this->form_validation->set_rules('solutionDescription','Description','trim');
    $this->form_validation->set_rules('solutionAdditonalInfo','Additonal Info','trim');
    $this->form_validation->set_rules('videolink','Video Link','trim|valid_url');

    if($this->form_validation->run()==TRUE)
    {

        $this->db->trans_begin();
        $no_error = TRUE;

        // -------- SLUG GENERATION --------
        $slug = $this->input->post('solutionSlugTitle',TRUE);

        if(empty($slug))
        {
            $title = $this->input->post('solutionTitle',TRUE);
            $slug  = url_title($title,'-',TRUE);
        }
        else
        {
            $slug  = url_title($slug,'-',TRUE);
        }

        // -------- MAIN DATA --------
        $input_data = [

            'sku'         => '',

            'title'       => $this->input->post('solutionTitle',TRUE),

            'category_id' => $this->input->post('solutionCategory',TRUE),

            'title_slug'  => $slug,

            'subtitle'    => $this->input->post('solutionSubtitle',TRUE),

            'short_desc'  => $this->input->post('solutionShortDesc',TRUE),

            'description' => $this->input->post('solutionDescription',TRUE),
             'additonal_info'  => $this->input->post('solutionAdditonalInfo',TRUE),

            'created_at'  => time(),

            'created_by'  => $this->session->userdata('user_id'),

            'language'    => $lang,

            'active'      => 1,

            'note'        => $this->input->post('solutionNote',TRUE)

        ];

        // -------- COVER IMAGE --------
        $cover_fields = [
            'solutionCoverImg'=>'cover_img',
            'solutionBackCoverImg'=>'additional_img'
        ];

        foreach($cover_fields as $field=>$db_field)
        {

            if(!empty($_FILES[$field]['name']))
            {

                $config = [
                    'upload_path'   => 'assets/uploads/solution',
                    'allowed_types' => 'jpg|jpeg|png',
                    'encrypt_name'  => TRUE,
                    'max_size'      => config_item('MAX_PR_IMG_FILE_SIZE')
                ];

                $file_info = [
                    'field_name'=>$field,
                    'file'=>&$_FILES[$field]
                ];

                $upload = image_upload($file_info,$config,FALSE,TRUE);

                if(!$upload['error'])
                {
                    $input_data[$db_field] = $upload['file_name'];
                }
                else
                {
                    $no_error = FALSE;
                }

            }

        }

        // -------- INSERT SOLUTION --------
        if($no_error)
        {
            $id = $this->solution_model->add($input_data);
        }

        // -------- VIDEO LINK --------
        if(!empty($id))
        {

            $video_link = $this->input->post('videolink',TRUE);

            if(!empty($video_link))
            {

                $video_data = [

                    'solution_id'=>$id,

                    'file'=>$video_link,

                    'file_for'=>'VG',

                    'file_type'=>'V',

                    'created_at'=>time(),

                    'created_by'=>$this->session->userdata('user_id'),

                    'active'=>1

                ];

                $this->solution_file_model->add($video_data);

            }

        }
        else
        {
            $no_error = FALSE;
        }

        // -------- GALLERY IMAGES --------
        $file_count = $this->input->post('solutionFilesCount');
        if ($file_count > 0) {
            $configGallery = array(
                'upload_path'   => 'assets/uploads/solution',
                'allowed_types' => 'png|jpeg|jpg',
                'encrypt_name'  => TRUE,
                'max_size'      => config_item('MAX_IMG_FILE_SIZE')
            );
            for ($i = 1; $i <= $file_count; $i++) {
                if (!empty($_FILES['solutionFile_' . $i]) && $_FILES['solutionFile_' . $i]['error'] == 0) {
                    $file_info = array('field_name' => 'solutionFile_' . $i, 'file' => &$_FILES['solutionFile_' . $i]);
                    $upload_result = image_upload($file_info, $configGallery, FALSE, TRUE);
                    if (!$upload_result['error']) {
                        $file_data = array(
                            'solution_id' => $id,
                            'file'        => $upload_result['file_name'],
                            'file_for'    => 'IG',
                            'file_type'   => 'I',
                            'created_at'  => time(),
                            'created_by'  => $this->session->userdata('user_id'),
                            'active'      => 1
                        );
                        $file_id = $this->solution_file_model->add($file_data);
                        if ($file_id > 0) {
                            $desc_data = array(
                                'title'      => $this->input->post('solutionFileTitle_' . $i),
                                'file_id'    => $file_id,
                                'language'   => $lang,
                                'created_at' => time(),
                                'created_by' => $this->session->userdata('user_id'),
                                'active'     => 1
                            );
                            $this->solution_file_description_model->add($desc_data);
                        }
                    }
                }
            }
        }

        // -------- DOCUMENTS --------
        if (!empty($_FILES['solutionDocumentFile']['name'][0])) {
            $configDocs = array(
                'upload_path'   => 'assets/uploads/document',
                'allowed_types' => 'pdf',
                'encrypt_name'  => TRUE,
                'max_size'      => config_item('MAX_IMG_FILE_SIZE')
            );
            $doc_count = count($_FILES['solutionDocumentFile']['name']);
            for ($i = 0; $i < $doc_count; $i++) {
                $_FILES['tempDocFile']['name']     = $_FILES['solutionDocumentFile']['name'][$i];
                $_FILES['tempDocFile']['type']     = $_FILES['solutionDocumentFile']['type'][$i];
                $_FILES['tempDocFile']['tmp_name'] = $_FILES['solutionDocumentFile']['tmp_name'][$i];
                $_FILES['tempDocFile']['error']    = $_FILES['solutionDocumentFile']['error'][$i];
                $_FILES['tempDocFile']['size']     = $_FILES['solutionDocumentFile']['size'][$i];

                $file_info_doc = array('field_name' => 'tempDocFile', 'file' => &$_FILES['tempDocFile']);
                $upload_result_doc = file_upload($file_info_doc, $configDocs);

                if (!$upload_result_doc['error']) {
                    $doc_data = array(
                        'solution_id' => $id,
                        'file'        => $upload_result_doc['file_name'],
                        'file_for'    => 'O',
                        'file_type'   => 'O',
                        'created_at'  => time(),
                        'created_by'  => $this->session->userdata('user_id'),
                        'active'      => 1
                    );
                    $file_id_doc = $this->solution_file_model->add($doc_data);
                    if ($file_id_doc > 0) {
                        $desc_data_doc = array(
                            'title'      => 'Document',
                            'file_id'    => $file_id_doc,
                            'language'   => $lang,
                            'created_at' => time(),
                            'created_by' => $this->session->userdata('user_id'),
                            'active'     => 1
                        );
                        $this->solution_file_description_model->add($desc_data_doc);
                    }
                }
            }
        }

        // -------- TRANSACTION --------
        if($this->db->trans_status()===FALSE || !$no_error)
        {

            $this->db->trans_rollback();

            $this->session->set_flashdata('error','Something went wrong');

        }
        else
        {

            $this->db->trans_commit();

            $this->session->set_flashdata('success','Saved successfully');

            redirect('panel/solution/all','refresh');

        }

    }

    // -------- LOAD FORM --------
    $this->data['solution_category']=$this->solution_category_model->get_all();

    $this->data['current_language']=$current_language;

    $this->data['languages']=$languages;

    $this->data['active_menu']='solution';

    $this->data['site_content']='add_solution';

    $this->load->view('panel/content',$this->data);
}
    public function ajax_add_solution_file($id, $lang = 1)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        //ajax add solution file
        $solution = $this->solution_model->get($id);
        $current_language = $this->language_model->get_language($lang);
        if (!$current_language || !$solution || $id < 0 || $lang < 0) {
            echo 'Something went wrong, Please try again.';
        } else if (!empty($_FILES['solutionFileUpdateBrowse'])) {
            $config = array();
            $config['upload_path'] = 'assets/uploads/solution';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
            if (!empty($_FILES['solutionFileUpdateBrowse']) && $_FILES['solutionFileUpdateBrowse']['error'] == 0) {
                $file_info = array('field_name' => 'solutionFileUpdateBrowse', 'file' => &$_FILES['solutionFileUpdateBrowse']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if ($upload_result['error']) {
                    echo $upload_result['error_msg'];
                } else {
                    $file_name = $upload_result['file_name'];
                    $input_data = array();
                    $input_data['solution_id'] = $id;
                    $input_data['file'] = $file_name;
                    $input_data['file_for'] = "IG";
                    $input_data['file_type'] = "I";
                    $input_data['created_at'] = time();
                    $input_data['created_by'] = $_SESSION['user_id'];
                    $input_data['active'] = 1;
                    $file_id = $this->solution_file_model->add($input_data);
                    $title = $this->input->post('solutionFileUpdateTitle');
                    $input_data = array();
                    $input_data['title'] = $title;
                    if ($this->solution_file_description_model->get_file_description($file_id, $lang)) {
                        $input_data['updated_at'] = time();
                        $input_data['updated_by'] = $_SESSION['user_id'];
                        $input_data['active'] = 1;
                        $this->solution_file_description_model->update($input_data, $file_id, $lang);
                    } else {
                        $input_data['file_id'] = $file_id;
                        $input_data['language'] = $lang;
                        $input_data['created_at'] = time();
                        $input_data['created_by'] = $_SESSION['user_id'];
                        $input_data['active'] = 1;
                        $this->solution_file_description_model->add($input_data);
                    }
                    echo TRUE;
                }
            }
        } else {
            echo 'File required.';
        }
    }

  public function ajax_get_solution_files()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        //ajax get all solution files
        $id = $this->input->post('solution_id');
        $lang = $this->input->post('language_id');
        $solution_images = $this->solution_file_model->get_files(array('solution_id' => $id, 'file_for' => 'IG', 'file_type' => 'I', 'active' => 1, 'language' => $lang));
        $this->data['solution_images'] = $solution_images;
        $this->load->view('panel/ajax/ajax_solution_files.php', $this->data);
    }
public function edit($id, $lang = 1)

{
    if (!$id) { redirect('panel/solution/all', 'refresh'); }

    $solution = $this->solution_model->get($id, $lang, FALSE);
    if (empty($solution)) {
        $this->session->set_flashdata('error', 'Solution not found.');
        redirect('panel/solution/all', 'refresh');
    }

    // MANDATORY: Validation rule for videolink
  $this->form_validation->set_rules('solutionCategory', 'Category', 'trim|required');
    $this->form_validation->set_rules('solutionTitle', 'Title', 'trim|required');
    $this->form_validation->set_rules('solutionSlugTitle', 'Slug Title', 'trim');
    $this->form_validation->set_rules('solutionSubtitle', 'Subtitle', 'trim');
    $this->form_validation->set_rules('solutionShortDesc', 'Short Description', 'trim');
    $this->form_validation->set_rules('solutionDescription', 'Description', 'trim');
     $this->form_validation->set_rules('solutionSlugTitle', 'Slug Title', 'trim');
    $this->form_validation->set_rules('videolink', 'Video Link', 'trim|valid_url');

    if ($this->form_validation->run() === TRUE) {
        $user_id = (int)$this->session->userdata('user_id');
        
        // $input_data = [
        //     'title'       => $this->input->post('solutionName'),
        //     'category_id' => $this->input->post('solutionCategory'),
        //     'updated_at'  => time(),
        //     'updated_by'  => $user_id
        // ];


          $input_data = [
    'title'        => $this->input->post('solutionTitle', TRUE),
    'category_id'  => $this->input->post('solutionCategory', TRUE),
    'title_slug'   => $this->input->post('solutionSlugTitle', TRUE),
    'subtitle'     => $this->input->post('solutionSubtitle', TRUE),
    'short_desc'   => $this->input->post('solutionShortDesc', TRUE),
    'description'  => $this->input->post('solutionDescription', TRUE),
     'additonal_info'  => $this->input->post('solutionAdditonalInfo', TRUE),
    'updated_by'   => $user_id,
    'updated_at'   => time(),
    'language'     => $lang,
    'active'       => $this->input->post('solutionStatus', TRUE) == 'Y' ? 1 : 0,
    'note'         => $this->input->post('solutionNote', TRUE)
];
        // Handle Image Upload
        if (!empty($_FILES['solutionCoverImg']['name'])) {
            $config['upload_path']   = './assets/uploads/solution/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['encrypt_name']  = TRUE;
            $upload_result = image_upload(['field_name' => 'solutionCoverImg', 'file' => &$_FILES['solutionCoverImg']], $config, FALSE, TRUE);
            if (!$upload_result['error']) {
                $input_data['cover_img'] = $upload_result['file_name'];
            }
        }

        // 1. Update Solution table
        $this->solution_model->update($input_data, $id);

        // 2. VIDEO LINK LOGIC
        $videoLink = trim($this->input->post('videolink'));
        // Fetch ANY existing video record for this solution (active or inactive)
        $current_video = $this->solution_file_model->get_video($id);

        if ($videoLink !== '') {
            if ($current_video) {
                // UPDATE existing record by its Primary Key ID
                $this->solution_file_model->update_video($current_video->id, $videoLink, $user_id);
            } else {
                // INSERT new record
                $this->db->insert('solution_files', [
                    'solution_id' => (int)$id,
                    'file'        => $videoLink,
                    'file_for'    => 'VG',
                    'file_type'   => 'V',
                    'created_at'  => time(),
                    'created_by'  => $user_id,
                    'active'      => 1
                ]);
            }
        } elseif ($current_video) {
            // User cleared the box, set active to 0
            $this->db->where('id', $current_video->id)->update('solution_files', ['active' => 0]);
        }

        // -------- GALLERY IMAGES --------
        $file_count = $this->input->post('solutionFilesCount');
        if ($file_count > 0) {
            $configGallery = array(
                'upload_path'   => 'assets/uploads/solution',
                'allowed_types' => 'png|jpeg|jpg',
                'encrypt_name'  => TRUE,
                'max_size'      => config_item('MAX_IMG_FILE_SIZE')
            );
            for ($i = 1; $i <= $file_count; $i++) {
                if (!empty($_FILES['solutionFile_' . $i]) && $_FILES['solutionFile_' . $i]['error'] == 0) {
                    $file_info = array('field_name' => 'solutionFile_' . $i, 'file' => &$_FILES['solutionFile_' . $i]);
                    $upload_result = image_upload($file_info, $configGallery, FALSE, TRUE);
                    if (!$upload_result['error']) {
                        $file_data = array(
                            'solution_id' => $id,
                            'file'        => $upload_result['file_name'],
                            'file_for'    => 'IG',
                            'file_type'   => 'I',
                            'created_at'  => time(),
                            'created_by'  => $this->session->userdata('user_id'),
                            'active'      => 1
                        );
                        $file_id = $this->solution_file_model->add($file_data);
                        if ($file_id > 0) {
                            $desc_data = array(
                                'title'      => $this->input->post('solutionFileTitle_' . $i),
                                'file_id'    => $file_id,
                                'language'   => $lang,
                                'created_at' => time(),
                                'created_by' => $this->session->userdata('user_id'),
                                'active'     => 1
                            );
                            $this->solution_file_description_model->add($desc_data);
                        }
                    }
                }
            }
        }

        // -------- DOCUMENTS --------
        if (!empty($_FILES['solutionDocumentFile']['name'][0])) {
            $configDocs = array(
                'upload_path'   => 'assets/uploads/document',
                'allowed_types' => 'pdf',
                'encrypt_name'  => TRUE,
                'max_size'      => config_item('MAX_IMG_FILE_SIZE')
            );
            $doc_count = count($_FILES['solutionDocumentFile']['name']);
            for ($i = 0; $i < $doc_count; $i++) {
                $_FILES['tempDocFile']['name']     = $_FILES['solutionDocumentFile']['name'][$i];
                $_FILES['tempDocFile']['type']     = $_FILES['solutionDocumentFile']['type'][$i];
                $_FILES['tempDocFile']['tmp_name'] = $_FILES['solutionDocumentFile']['tmp_name'][$i];
                $_FILES['tempDocFile']['error']    = $_FILES['solutionDocumentFile']['error'][$i];
                $_FILES['tempDocFile']['size']     = $_FILES['solutionDocumentFile']['size'][$i];

                $file_info_doc = array('field_name' => 'tempDocFile', 'file' => &$_FILES['tempDocFile']);
                $upload_result_doc = file_upload($file_info_doc, $configDocs);

                if (!$upload_result_doc['error']) {
                    $doc_data = array(
                        'solution_id' => $id,
                        'file'        => $upload_result_doc['file_name'],
                        'file_for'    => 'O',
                        'file_type'   => 'O',
                        'created_at'  => time(),
                        'created_by'  => $this->session->userdata('user_id'),
                        'active'      => 1
                    );
                    $file_id_doc = $this->solution_file_model->add($doc_data);
                    if ($file_id_doc > 0) {
                        $desc_data_doc = array(
                            'title'      => 'Document',
                            'file_id'    => $file_id_doc,
                            'language'   => $lang,
                            'created_at' => time(),
                            'created_by' => $this->session->userdata('user_id'),
                            'active'     => 1
                        );
                        $this->solution_file_description_model->add($desc_data_doc);
                    }
                }
            }
        }

        $this->session->set_flashdata('success', 'Solution updated successfully.');
        redirect('panel/solution/all', 'refresh');
    }

    // --- Prepare View Data ---
    $current_language = $this->language_model->get_language($lang);
    $video_row = $this->solution_file_model->get_video($id);

    // Only show link in the input if it's currently active
    $this->data['video_link']               = (!empty($video_row) && $video_row->active == 1) ? $video_row->file : '';
    $this->data['solution']                 = $solution;
    $this->data['id']                       = $id;
    $this->data['lang']                     = $lang;
    $this->data['current_language']         = $current_language;
    $this->data['languages']                = $this->language_model->get_languages(['status' => 1, 'for_site' => 1]);
    $this->data['solution_languages']       = [];
    $this->data['solution_category']        = $this->solution_category_model->get_all();
    $this->data['solution_additional_info'] = $this->solution_additional_info_model->get_by_solution_id($id, $lang) ?: [];
    $this->data['solution_images']          = $this->solution_file_model->get_files(['solution_id' => $id, 'file_for' => 'IG', 'file_type' => 'I', 'active' => 1]) ?: [];
    $this->data['solution_documents']       = $this->solution_file_model->get_files(['solution_id' => $id, 'file_for' => 'O', 'file_type' => 'O', 'active' => 1]) ?: [];

    $this->data['active_menu']  = 'solution';
    $this->data['site_content'] = 'edit_solution';
    $this->load->view('panel/content', $this->data);
}
public function delete_solution_document($id, $file_id, $lang = 1)
    {
        $filter = array();
        $filter['file_id'] = $file_id;
        $filter['solution_id'] = $id;
        $file_info = $this->solution_file_model->get_file($filter);
        if ($file_info) {
            if ($file_info->file_type == 'O') {
                if (file_exists('./assets/uploads/document/' . $file_info->file) && !empty($file_info->file)) {
                    unlink('./assets/uploads/document/' . $file_info->file);
                }
            }
            $this->solution_file_model->delete_file($file_id);
            $this->solution_file_description_model->delete_file_description($file_id, $lang);
            $this->session->set_flashdata('success', 'Document deleted successfully.');
        }
        redirect('panel/solution/edit/' . $id . '/' . $lang, 'refresh');
    }

    public function edit_file($id, $file_id, $lang = 1)
    {
        $solution = $this->solution_model->get($id);
        $current_language = $this->language_model->get_language($lang);
        $solution_file = $this->solution_file_model->get_solution_files($file_id);
        $filter = array();
        $filter['status'] = 1;
        $filter['for_site'] = 1;
        $languages = $this->language_model->get_languages($filter);
        if (!$current_language || !$solution_file || !$solution || $id < 0 || $file_id < 0) {
            redirect('panel/solution/all', 'refresh');
        }
        $file_desc_languages = $this->solution_file_description_model->get_languages($file_id);
        $solution_file_desc = $this->solution_file_description_model->get_file_description($file_id, $lang);
        $this->form_validation->set_rules('fileTitle', 'Title', 'trim');
        $this->form_validation->set_rules('fileDescription', 'Description', 'trim');
        if ($this->form_validation->run() === TRUE) {
            $input_data = array();
            $input_data['file_id'] = $solution_file->id;
            $input_data['title'] = $this->input->post('fileTitle');
            $input_data['description'] = $this->input->post('fileDescription');
            $input_data['language'] = $lang;
            $input_data['active'] = 1;
            if ($solution_file_desc) {
                $input_data['updated_at'] = time();
                $input_data['updated_by'] = $_SESSION['user_id'];
                $this->solution_file_description_model->update($input_data, $solution_file_desc->id);
            } else {
                $input_data['created_at'] = time();
                $input_data['created_by'] = $_SESSION['user_id'];
                $this->solution_file_description_model->add($input_data);
            }
            $config = array();
            $config['upload_path'] = 'assets/uploads/solution';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
            if (!empty($_FILES['filesolution']) && $_FILES['filesolution']['error'] == 0) {
                $file_info = array('field_name' => 'filesolution', 'file' => &$_FILES['filesolution']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $file_name = $upload_result['file_name'];
                    $input_data = array();
                    $input_data['file'] = $file_name;
                    if (file_exists('./assets/uploads/solution/' . $solution_file->file) && !empty($solution_file->file)) {
                        unlink('./assets/uploads/solution/' . $solution_file->file);
                        unlink('./assets/uploads/solution/thumb_' . $solution_file->file);
                    }
                    $this->solution_file_model->update($input_data, $solution_file->id);
                } else {
                    $this->data['filesolutionError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }
            $config = array();
            $config['upload_path'] = 'assets/uploads/solution';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');
            if (!empty($_FILES['filesolutionLarge']) && $_FILES['filesolutionLarge']['error'] == 0) {
                $file_info = array('field_name' => 'filesolutionLarge', 'file' => &$_FILES['filesolutionLarge']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $file_name = $upload_result['file_name'];
                    $input_data = array();
                    $input_data['file_lg'] = $file_name;
                    if (file_exists('./assets/uploads/solution/' . $solution_file->file_lg) && !empty($solution_file->file_lg)) {
                        unlink('./assets/uploads/solution/' . $solution_file->file_lg);
                        unlink('./assets/uploads/solution/thumb_' . $solution_file->file_lg);
                    }
                    $this->solution_file_model->update($input_data, $solution_file->id);
                } else {
                    $this->data['filesolutionLargeError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }
            $this->session->set_flashdata('success', 'Saved successfully.');
            redirect('panel/solution/edit_file/' . $solution->id . '/' . $solution_file->id . '/' . $current_language->id, 'refresh');
        }
        $this->data['current_language'] = $current_language;
        $this->data['file_desc_languages'] = is_array($file_desc_languages) ? $file_desc_languages : array();
        $this->data['solution_file_desc'] = $solution_file_desc;
        $this->data['solution'] = $solution;
        $this->data['languages'] = $languages;
        $this->data['solution_file'] = $solution_file;
        $this->data['active_menu'] = 'solution';
        $this->data['site_content'] = 'edit_solution_file';
        $this->load->view('panel/content', $this->data);
    }

    public function delete_cover_img($id, $lang = '1')
    {
        //edit solution based on language
        if ($id > 0 && $lang == '1') {
            $solution = $this->solution_model->get($id);
        } else if ($id > 0 && $lang > 0) {
            $solution = $this->solution_model->get_by_parent($id, $lang);
        } else {
            redirect('panel/solution/all', 'refresh');
        }
        if (file_exists('./assets/uploads/solution/' . $solution->cover_img) && !empty($solution->cover_img)) {
            unlink('./assets/uploads/solution/' . $solution->cover_img);
            unlink('./assets/uploads/solution/thumb_' . $solution->cover_img);
        }
        $input_data['cover_img'] = '';
        $this->solution_model->update($input_data, $solution->id);
        $this->session->set_flashdata('success', 'Image deleted successfully.');
        redirect('panel/solution/edit/' . $id . '/' . $lang, 'refresh');
    }

    public function ajax_delete_solution_file($id, $lang = 1)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        //ajax delete_solution file
        if ($id > 0 && $lang > 0) {
            $file_id = $this->input->post('deletesolutionFileId');
            $filter = array();
            $filter['file_id'] = $file_id;
            $filter['solution_id'] = $id;
            $file_info = $this->solution_file_model->get_file($filter);
            if ($file_info) {
                if ($file_info->file_type == 'I') {
                    if (file_exists('./assets/uploads/solution/' . $file_info->file) && !empty($file_info->file)) {
                        unlink('./assets/uploads/solution/' . $file_info->file);
                        unlink('./assets/uploads/solution/thumb_' . $file_info->file);
                    }
                }
                $this->solution_file_model->delete_file($file_id);
                $this->solution_file_description_model->delete_file_description($file_id, $lang);
                echo TRUE;
            }
        }
    }
    public function delete_solution($id)
    {
        $solution = $this->solution_model->get_solution_without_status($id);
        $go_forward = null;

        if ($solution) {
            if ($this->solution_model->delete_solution($id)) {
                $go_forward = true;
            }
        } else {
            $go_forward = false;
        }
        if ($go_forward) {
            $this->session->set_flashdata('success', 'Service deleted successfully.');
            redirect('panel/solution/all', 'refresh');
        } else {
            $this->session->set_flashdata('error', 'Something went wrong, Please try again.');
        }
    }

    public function ajax_update_solution_document_title()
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
            $this->solution_file_description_model->update($update, $doc_id);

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
        //edit solution based on language
        if ($id > 0 && $lang == '1') {
            $solution = $this->solution_model->get($id);
        } else if ($id > 0 && $lang > 0) {
            $solution = $this->solution_model->get_by_parent($id, $lang);
        } else {
            redirect('panel/solution/all', 'refresh');
        }
        if (file_exists('./assets/uploads/solution/' . $solution->additional_img) && !empty($solution->additional_img)) {
            unlink('./assets/uploads/solution/' . $solution->additional_img);
            unlink('./assets/uploads/solution/thumb_' . $solution->additional_img);
        }
        $input_data['additional_img '] = '';
        $this->solution_model->update($input_data, $solution->id);
        $this->session->set_flashdata('success', 'Image deleted successfully.');
        redirect('panel/solution/edit/' . $id . '/' . $lang, 'refresh');
    }
}
