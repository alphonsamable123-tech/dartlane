<?php

defined('BASEPATH') or exit('No direct script access allowed');

class About extends CO_Web_Controller
{

    function __construct()
    {
        parent::__construct();
        // loading models
        $this->load->model('Page_model', 'page_model');
           $this->load->model('Bio_model', 'bio_model');
        $this->load->model('Testimonial_model', 'testimonial_model');
        $this->load->model('File_model', 'file_model');
        $this->load->model('Faq_model', 'faq_model');
        $this->load->model('Page_file_model', 'page_file_model');
        $this->load->model('Page_file_description_model', 'page_file_description_model');
        $this->load->model('Status_model', 'status_model');
        $this->load->model('Solution_category_model', 'solution_category_model');
        $this->load->model('Contact_model', 'contact_model');
    }

    public function index()
    {
        $this->data['banners']      = $this->file_model->get_all(2);
          $this->data['company'] = $this->bio_model->get(1);
        $this->data['why']        = $this->page_model->get(5);
        $this->data['mission']      = $this->page_model->get(6);
        $this->data['vision']  = $this->page_model->get(7);
         $this->data['awards']  = $this->page_model->get(8);

        $this->data['status']       = $this->status_model->get_all();
        $this->data['youtrusted']   = $this->page_model->get(2);
        $this->data['active_menu']  = 'about';
        $this->data['site_content'] = 'about';
        $this->data['fq']           = $this->faq_model->get_all();
        $this->data['testimonialhead'] = $this->page_model->get(9);

        $this->data['testimonials'] = $this->testimonial_model->get_all();

        $this->load->view('web/content', $this->data);
    }
}