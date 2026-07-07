<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Blog extends CO_Panel_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('image_lib');
        $this->load->model('Album_model', 'album_model');
        $this->load->model('File_model', 'file_model');
        $this->load->model('File_description_model', 'file_description_model');
        $this->load->model('Language_model', 'language_model');
        $this->load->model('Blog_model', 'blog_model');
        $this->load->helper('file_upload');
        $this->load->helper('image_upload');
        $this->data['albumImgError'] = '';
        $this->data['fileAlbumError'] = '';
        $this->data['blogDescImgError'] = '';  // ✅ added
        $this->data['blogBrandImgError'] = ''; // ✅ added

        $controller_config = array();
        $controller_config['disable_blog_title'] = TRUE;
        $controller_config['disable_blog_slug_title'] = TRUE;
        $controller_config['disable_blog_type'] = TRUE;
        $controller_config['disable_blog_save_draft'] = TRUE;
        $controller_config['disable_blog_seo'] = TRUE;
        $controller_config['disable_blog_canonical_url'] = TRUE;
        $controller_config['disable_blog_short_description'] = False;
        $controller_config['disable_blog_brand_img'] = TRUE;
        $controller_config['disable_blog_area'] = TRUE;
        $controller_config['disable_blog_date'] = FALSE;
        $controller_config['disable_blog_description'] = FALSE;
        $controller_config['disable_blog_description_img'] = FALSE; // ✅ added

        $this->data['cover_img_note'] = "Recommended image dimension 600 x 450px. Supports jpg, jpeg and png.";
        $this->data['author_img_note'] = "Recommended image dimension 600 x 600px. Supports jpg, jpeg and png.";
        $this->data['controller_config'] = $controller_config;
    }

    public function index()
    {
        redirect('panel/blog/all', 'refresh');
    }

    public function all()
    {
        $filter = array();
        $this->form_validation->set_rules('filterNewsTitle', 'filterNewsTitle', 'trim');
        if ($this->form_validation->run() === TRUE) {
            $title = $this->input->post('filterNewsTitle');
            if ($this->input->post('filterNewsTitle') != '') {
                $filter['title'] = $title;
            }
            if ($this->input->post('filterNewsPublishedAt') != '') {
                $filterNewsPublishedAt = explode('-', $this->input->post('filterNewsPublishedAt'));
                if (!empty($filterNewsPublishedAt[0])) {
                    $filterNewsPublishedAt[0] = str_replace('/', '-', $filterNewsPublishedAt[0]);
                    $filter['from_created_at'] = strtotime($filterNewsPublishedAt[0]);
                }
                if (!empty($filterNewsPublishedAt[1])) {
                    $filterNewsPublishedAt[1] = str_replace('/', '-', $filterNewsPublishedAt[1]);
                    $filter['to_created_at'] = strtotime($filterNewsPublishedAt[1]);
                }
            }
        }
        $this->data['blogs'] = $this->blog_model->get_all_for_panel($filter);
        $this->data['active_menu'] = 'blog';
        $this->data['site_content'] = 'blog';
        $this->load->view('panel/content', $this->data);
    }

    public function add($lang = 1)
    {
        // ✅ title: trim only (hidden input, no required)
        $this->form_validation->set_rules('blogTitle', 'title', 'trim');
        // ✅ slug validation removed
        $this->form_validation->set_rules('blogSubtitle', 'subtitle', 'trim|max_length[30]');
        $this->form_validation->set_rules('blogArea', 'blogArea', 'trim');
        $this->form_validation->set_rules('project_date', 'Project Date', 'trim');
        $this->form_validation->set_rules('blogShortDesc', 'short description', 'trim|max_length[400]');
        $this->form_validation->set_rules('blogDescription', 'description', 'trim|max_length[10000]');
        // ✅ removed min_length from SEO
        $this->form_validation->set_rules('blogSeoTitle', 'blogSeoTitle', 'trim|max_length[60]');
        $this->form_validation->set_rules('blogSeoMetaKeywords', 'blogSeoMetaKeywords', 'trim|max_length[160]');
        $this->form_validation->set_rules('blogSeoMetaDescription', 'blogSeoMetaDescription', 'trim|max_length[160]');
        $this->form_validation->set_rules('blogSeoCanonicalUrl', 'blogSeoCanonicalUrl', 'trim');

        if ($this->form_validation->run() === TRUE) {
            $input_data = array();
            $no_error = TRUE;

            $input_data['title'] = $this->input->post('blogTitle'); // ✅ uncommented
            // slug not saved ✅
            $input_data['subtitle'] = $this->input->post('blogSubtitle');
            $input_data['additional_info'] = $this->input->post('blogArea');
            $input_data['project_date'] = $this->input->post('project_date');
            $input_data['short_desc'] = $this->input->post('blogShortDesc');
            $input_data['description'] = $this->input->post('blogDescription');
            $input_data['seo_title'] = $this->input->post('blogSeoTitle');
            $input_data['seo_meta_keywords'] = $this->input->post('blogSeoMetaKeywords');
            $input_data['seo_meta_description'] = $this->input->post('blogSeoMetaDescription'); // ✅ fixed tab typo
            $input_data['seo_canonical_url'] = $this->input->post('blogSeoCanonicalUrl');
            $input_data['created_at'] = time();
            $input_data['created_by'] = $_SESSION['user_id'];
            $input_data['language'] = $lang;
            $input_data['active'] = 1;

            $config = array();
            $config['upload_path'] = 'assets/uploads/blog/'; // ✅ fixed trailing slash
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');

            // ✅ fixed $_FILES check
            if (!empty($_FILES['blogDescImg']['name']) && $_FILES['blogDescImg']['error'] == 0) {
                $file_info = array('field_name' => 'blogDescImg', 'file' => &$_FILES['blogDescImg']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $input_data['desc_img'] = $upload_result['file_name'];
                } else {
                    $this->data['blogDescImgError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }

            // ✅ fixed $_FILES check
            if (!empty($_FILES['blogBrandImg']['name']) && $_FILES['blogBrandImg']['error'] == 0) {
                $file_info = array('field_name' => 'blogBrandImg', 'file' => &$_FILES['blogBrandImg']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $input_data['brand_img'] = $upload_result['file_name'];
                } else {
                    $this->data['blogBrandImgError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }

            if ($no_error == TRUE) {
                $blog_id = $this->blog_model->add($input_data);
                if ($blog_id <= 0) $no_error = FALSE;
            }

            if ($no_error == FALSE) {
                $this->session->set_flashdata('error', 'Something went wrong, Please try again.');
            } else {
                $this->session->set_flashdata('success', 'Saved successfully.');
                redirect('panel/blog/all', 'refresh');
            }
        }

        $this->data['active_menu'] = 'blog';
        $this->data['site_content'] = 'add_blog';
        $this->load->view('panel/content', $this->data);
    }

    public function edit($id, $lang = 1)
    {
        $language_parent = '';
        if ($id > 0) {
            $current_blog = $this->blog_model->get_for_panel($id);
        } else {
            redirect('panel/blog/all', 'refresh');
        }

        // ✅ title: trim only, slug removed
        $this->form_validation->set_rules('blogTitle', 'title', 'trim');
        $this->form_validation->set_rules('blogSubtitle', 'subtitle', 'trim|max_length[30]');
        $this->form_validation->set_rules('blogArea', 'blogArea', 'trim');
        $this->form_validation->set_rules('project_date', 'Project Date', 'trim');
        $this->form_validation->set_rules('blogShortDesc', 'short_description', 'trim|max_length[400]');
        $this->form_validation->set_rules('blogDescription', 'description', 'trim|max_length[10000]');
        // ✅ removed min_length from SEO
        $this->form_validation->set_rules('blogSeoTitle', 'blogSeoTitle', 'trim|max_length[60]');
        $this->form_validation->set_rules('blogSeoMetaKeywords', 'blogSeoMetaKeywords', 'trim|max_length[160]');
        $this->form_validation->set_rules('blogSeoMetaDescription', 'blogSeoMetaDescription', 'trim|max_length[160]');
        $this->form_validation->set_rules('blogSeoCanonicalUrl', 'blogSeoCanonicalUrl', 'trim');
        $this->form_validation->set_rules('blogStatus', 'blogStatus', 'trim');

        if ($this->form_validation->run() === TRUE) {
            $input_data = array();
            $no_error = TRUE;

            $input_data['title'] = $this->input->post('blogTitle');
            // slug not saved ✅
            $input_data['subtitle'] = $this->input->post('blogSubtitle');
            $input_data['additional_info'] = $this->input->post('blogArea');
            $input_data['project_date'] = $this->input->post('project_date');
            $input_data['short_desc'] = $this->input->post('blogShortDesc');
            $input_data['description'] = $this->input->post('blogDescription');
            $input_data['seo_title'] = $this->input->post('blogSeoTitle');
            $input_data['seo_meta_keywords'] = $this->input->post('blogSeoMetaKeywords');
            $input_data['seo_meta_description'] = $this->input->post('blogSeoMetaDescription'); // ✅ fixed tab typo
            $input_data['seo_canonical_url'] = $this->input->post('blogSeoCanonicalUrl');
            $input_data['language'] = $lang;
            $input_data['active'] = $this->input->post('blogStatus');

            $config = array();
            $config['upload_path'] = 'assets/uploads/blog/'; // ✅ fixed trailing slash
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['encrypt_name'] = TRUE;
            $config['max_size'] = config_item('MAX_IMG_FILE_SIZE');

            // ✅ fixed $_FILES check
            if (!empty($_FILES['blogDescImg']['name']) && $_FILES['blogDescImg']['error'] == 0) {
                $file_info = array('field_name' => 'blogDescImg', 'file' => &$_FILES['blogDescImg']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    if (file_exists('./assets/uploads/blog/' . $current_blog->desc_img) && !empty($current_blog->desc_img)) {
                        unlink('./assets/uploads/blog/' . $current_blog->desc_img);
                        unlink('./assets/uploads/blog/thumb_' . $current_blog->desc_img);
                    }
                    $input_data['desc_img'] = $upload_result['file_name'];
                } else {
                    $this->data['blogDescImgError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }

            // ✅ fixed $_FILES check
            if (!empty($_FILES['blogBrandImg']['name']) && $_FILES['blogBrandImg']['error'] == 0) {
                $file_info = array('field_name' => 'blogBrandImg', 'file' => &$_FILES['blogBrandImg']);
                $upload_result = image_upload($file_info, $config, FALSE, TRUE);
                if (!$upload_result['error']) {
                    $input_data['brand_img'] = $upload_result['file_name'];
                } else {
                    $this->data['blogBrandImgError'] = $upload_result['error_msg'];
                    $no_error = FALSE;
                }
            }

            if ($no_error == TRUE) {
                if ($current_blog) {
                    $input_data['updated_at'] = time();
                    $input_data['updated_by'] = $_SESSION['user_id'];
                    $this->blog_model->add($input_data, $current_blog->id);
                } else {
                    $input_data['created_at'] = time();
                    $input_data['created_by'] = $_SESSION['user_id'];
                    $this->blog_model->add($input_data);
                }
            }

            if ($no_error == FALSE) {
                $this->session->set_flashdata('error', 'Something went wrong, Please try again.');
            } else {
                $this->session->set_flashdata('success', 'Saved successfully.');
                redirect('panel/blog/all', 'refresh');
            }
        }

        $this->data['blog'] = $current_blog;
        $this->data['active_menu'] = 'blog';
        $this->data['site_content'] = 'edit_blog';
        $this->load->view('panel/content', $this->data);
    }

    public function delete_cover_img($id, $lang = '1')
    {
        if ($id > 0 && $lang == '1') {
            $blog = $this->blog_model->get($id, $lang);
        } else {
            redirect('panel/blog/all', 'refresh');
        }
        if (file_exists('./assets/uploads/blog/' . $blog->desc_img) && !empty($blog->desc_img)) {
            unlink('./assets/uploads/blog/' . $blog->desc_img);
            unlink('./assets/uploads/blog/thumb_' . $blog->desc_img);
        }
        $input_data['desc_img'] = '';
        $this->blog_model->update($input_data, $blog->id);
        $this->session->set_flashdata('success', 'Image deleted successfully.');
        redirect('panel/blog/edit/' . $blog->id . '/' . $lang, 'refresh');
    }

    public function delete_brand_img($id, $lang = '1')
    {
        if ($id > 0 && $lang == '1') {
            $blog = $this->blog_model->get($id, $lang);
        } else {
            redirect('panel/blog/all', 'refresh');
        }
        if (file_exists('./assets/uploads/blog/' . $blog->brand_img) && !empty($blog->brand_img)) {
            unlink('./assets/uploads/blog/' . $blog->brand_img);
            unlink('./assets/uploads/blog/thumb_' . $blog->brand_img);
        }
        $input_data['brand_img'] = '';
        $this->blog_model->update($input_data, $blog->id);
        $this->session->set_flashdata('success', 'Image deleted successfully.');
        redirect('panel/blog/edit/' . $blog->id . '/' . $lang, 'refresh');
    }

    public function delete($id)
    {
        $blog = $this->blog_model->get($id);
        $blog_image = $blog->desc_img;
        $go_forward = null;
        if ($this->blog_model->delete_blog($id)) {
            if (file_exists('./assets/uploads/blog/' . $blog_image) && !empty($blog_image)) {
                unlink('./assets/uploads/blog/' . $blog_image);
                unlink('./assets/uploads/blog/thumb_' . $blog_image);
                $go_forward = true;
            } elseif (empty($blog_image)) {
                $go_forward = true;
            } else {
                $go_forward = false;
            }
        } else {
            $go_forward = false;
        }

        if ($go_forward) {
            $this->session->set_flashdata('success', 'Blog deleted successfully.');
            redirect('panel/blog/all', 'refresh');
        } else {
            $this->session->set_flashdata('error', 'Something went wrong, Please try again.');
        }
    }
}