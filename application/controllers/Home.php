<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CO_Web_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('File_model', 'file_model');
         $this->load->model('Faq_model', 'faq_model');
        $this->load->model('Album_model', 'album_model');
         $this->load->model('Career_model', 'career_model');
        $this->load->model('Page_model', 'page_model');
         $this->load->model('Testimonial_model', 'testimonial_model');
         $this->load->model('Brand_model', 'brand_model');
          $this->load->model('Bio_model', 'bio_model');
         $this->load->model('Blog_model', 'blog_model');
         $this->load->model('Company_model', 'company_model');
          $this->load->model('Article_model', 'article_model');
           $this->load->model('Product_model', 'product_model');


        //loading library
        $this->load->library('email');
    }

    public function index()
    {
      $this->data['sliders'] = $this->file_model->get_all(5);
       $this->data['work'] = $this->article_model->get_all();
         $this->data['holdings'] = $this->career_model->get_all();
          $this->data['company'] = $this->bio_model->get(1);
      $this->data['contact'] = $this->page_model->get(1);
        $this->data['project'] = $this->page_model->get(2);
          $this->data['explore'] = $this->page_model->get(4);
       $this->data['client'] = $this->page_model->get(3);
        $this->data['dartlaneheading'] = $this->page_model->get(11);
       $this->data['recurring'] = $this->company_model->get(2);
      $this->data['home_banners'] = $this->file_model->get_all(1);
      $this->data['car'] = $this->product_model->get_all_product(['active' => '1']);
        $this->data['online'] = $this->page_model->get(4);
         $this->data['convenient'] = $this->page_model->get(5);
            $this->data['top'] = $this->page_model->get(6);
    $this->data['testimonials'] = $this->testimonial_model->get_all();
           $this->data['blog'] = $this->blog_model->get_all();
            $this->data['whychoose'] = $this->page_model->get(13);
            
                 $this->data['pricing'] = $this->page_model->get(16);
                      $this->data['safe'] = $this->page_model->get(17);
                       $this->data['complete'] = $this->page_model->get(18);
                         $this->data['customer'] = $this->page_model->get(19);
                          $this->data['fq'] = $this->faq_model->get_all();
         
 
// echo "<pre>";
// print_r($this->data['services']);
// echo "</pre>";
// exit;
 
 
    
        $this->data['active_menu'] = 'home';
        $this->data['site_content'] = 'home';
         
        $this->load->view('web/content', $this->data);
    }

    // public function contact_form()
    // {
    //     $settings = $this->settings_model->get(1);
    //     $contact_email = $this->data['settings']->contact_email;
    //     $response_arr['error'] = true;
    //     if ($_POST) {
    //         // echo"<pre>";print_r($_POST);exit;
    //         $name = $_POST['first_name'] . " " . $_POST['last_name'];
    //         $email = $_POST['email'];
    //         $phone = $_POST['phone'];
    //         $message = $_POST['message'];
    //         // $this->form_validation->set_rules('first_name', 'first_name', 'trim|required');
    //         // $this->form_validation->set_rules('last_name', 'last_name', 'trim|required');
    //         // $this->form_validation->set_rules('email', 'email', 'trim|required|valid_email');
    //         // $this->form_validation->set_rules('phone', 'phone', 'trim');
    //         // $this->form_validation->set_rules('message', 'message', 'trim');
    //         if (trim($_POST['first_name']) != '' && trim($_POST['last_name']) != '' && trim($_POST['email']) != '' && trim($_POST['phone']) != '') {
    //             // if ($this->form_validation->run() === true) {
    //             $msg = '';
    //             $msg .= '<style>* {box-sizing: border-box;}body {margin: 0;padding: 0;}a[x-apple-data-detectors] {color: inherit !important;text-decoration: inherit !important;}#MessageViewBody a {color: inherit;text-decoration: none;}p {line-height: inherit}.desktop_hide,.desktop_hide table {mso-hide: all;display: none;max-height: 0px;overflow: hidden;}.image_block img+div {display: none;}@media (max-width:660px) {.desktop_hide table.icons-inner,.social_block.desktop_hide .social-table {display: inline-block !important;}.icons-inner {text-align: center;}.icons-inner td {margin: 0 auto;}.image_block img.big,.row-content {width: 100% !important;}.mobile_hide {display: none;}.stack .column {width: 100%;display: block;}.mobile_hide {min-height: 0;max-height: 0;max-width: 0;overflow: hidden;font-size: 0px;}.desktop_hide,.desktop_hide table {display: table !important;max-height: none !important;}.row-4 .column-1 .block-2.text_block td.pad {padding: 25px 0 0 !important;}}</style>';

    //             $msg .= '<table class="nl-container" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #FFFFFF;"><tbody><tr><td><table class="row row-1" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;"><tbody><tr><td><table class="row-content stack" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; color: #000000; width: 640px;" width="640">';
    //             $msg .= '	<tbody><tr><td class="column column-1" width="50%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; background-color: #f2f7f9; padding-left: 25px; padding-right: 25px; padding-top: 15px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">';
    //             $msg .= '<table class="image_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;"><tr><td class="pad" style="width:100%;padding-right:0px;padding-left:0px;"><div class="alignment" align="center" style="line-height:10px"><a href="' . base_url("/") . '" target="_blank" style="outline:none" tabindex="-1"><img src="' . base_url("assets/web/images/logo.png") . '" style="display: block; height: auto; border: 0; width: 189px; max-width: 100%;" width="189" alt="Logo" title="Logo"></a></div>';
    //             $msg .= '</td></tr></table></td><td class="column column-2" width="50%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; background-color: #f2f7f9; padding-left: 25px; padding-right: 25px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">';
    //             $msg .= '<table class="empty_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">';
    //             $msg .= '<tr><td class="pad"><div></div></td></tr></table></td></tr></tbody></table></td></tr></tbody></table>';
    //             $msg .= '<table class="row row-2" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">';
    //             $msg .= '<tbody><tr><td><table class="row-content stack" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; color: #000000; width: 640px;" width="640"><tbody><tr><td class="column column-1" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 40px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">';

    //             $msg .= '<table class="row row-4" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">';
    //             $msg .= '<tbody><tr><td><table class="row-content stack" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-radius: 0; color: #000000; width: 640px;" width="640">';
    //             $msg .= '<tbody><tr><td class="column column-1" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 5px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">';
    //             $msg .= '<table class="divider_block block-1" width="100%" border="0" cellpadding="10" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">';
    //             $msg .= '<tr><td class="pad"><div class="alignment" align="center"><table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">';
    //             $msg .= '<tr><td class="divider_inner" style="font-size: 1px; line-height: 1px; border-top: 1px solid #dddddd;"><span>&#8202;</span></td></tr></table></div></td></tr></table>';
    //             $msg .= '<table class="text_block block-2" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;">';
    //             $msg .= '<tr><td class="pad" style="padding-top:30px;"><div style="font-family: sans-serif"><div class style="font-size: 12px; font-family: Montserrat, Trebuchet MS, Lucida Grande, Lucida Sans Unicode, Lucida Sans, Tahoma, sans-serif; mso-line-height-alt: 24px; color: #555555; line-height: 2;">';
    //             $msg .= '<p style="margin: 0; font-size: 14px; mso-line-height-alt: 36px;"><span style="font-size:18px;">Name:</span>' . $name . '</p><p style="margin: 0; font-size: 14px; mso-line-height-alt: 36px;"><span style="font-size:18px;">Email:</span>' . $email . '</p><p style="margin: 0; font-size: 14px; mso-line-height-alt: 36px;"><span style="font-size:18px;">Contact No:</span>' . $phone . '</p><p style="margin: 0; font-size: 14px; mso-line-height-alt: 36px;"><span style="font-size:18px;">Message:</span>' . nl2br($message) . '</p></div></div></td></tr></table></td></tr></tbody></table></td></tr></tbody></table>';


    //             $this->email->from($email, $name);
    //             $this->email->to($contact_email);

    //             $this->email->subject('Enquiry from ' . $name . ' on ' . date("d-m-y", time()));
    //             $this->email->message($msg);

    //             $sent = $this->email->send();
    //             if ($sent) {
    //                 echo json_encode(['success' => true]);
    //             } else {
    //                 echo json_encode(['fail' => true]);
    //             }
    //         } else {
    //             if (trim($_POST['first_name']) == '') {
    //                 $response_arr['first_name_error'] = "First Name Required";
    //             }
    //             if (trim($_POST['last_name']) == '') {
    //                 $response_arr['last_name_error'] = "Last Name Required";
    //             }
    //             if (trim($_POST['phone']) == '') {
    //                 $response_arr['phone_error'] = "Phone Number Required";
    //             }
    //             if (trim($_POST['email']) == '') {
    //                 $response_arr['email_error'] = "Email Required";
    //             }
    //             echo json_encode($response_arr);
    //         }
    //     }
    // }


    public function send()
{
    ob_start();
    header('Content-Type: application/json');
    $this->load->library(['form_validation', 'email']);

    $this->form_validation->set_rules('contact_name',    'Name',    'trim|required');
    $this->form_validation->set_rules('company_name',    'Company', 'trim|required');
    $this->form_validation->set_rules('contact_email',   'Email',   'trim|required|valid_email');
    $this->form_validation->set_rules('contact_number',  'Phone',   'trim|required');
    $this->form_validation->set_rules('contact_subject', 'Subject', 'trim|required');
    $this->form_validation->set_rules('message',         'Message', 'trim|required');

    if ($this->form_validation->run() === FALSE) {
        ob_end_clean();
        echo json_encode(['status' => 'error', 'message' => validation_errors()]);
        return;
    }

    $panel     = $this->settings_model->get(1);
    $cc_emails = [];

    if (!empty($panel->contact_email)) {
        foreach (explode(',', $panel->contact_email) as $email) {
            $email = trim($email);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $cc_emails[] = $email;
            }
        }
    }

    if (empty($cc_emails)) {
        ob_end_clean();
        echo json_encode(['status' => 'error', 'message' => 'No admin emails found.']);
        return;
    }

    // Skip reCAPTCHA on localhost
    $is_local = in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1']);
    if (!$is_local) {
        $captcha = $this->getCaptcha($this->input->post('g-recaptcha-response'));
        if (!$captcha || !$captcha->success || $captcha->score < 0.5) {
            ob_end_clean();
            echo json_encode(['status' => 'error', 'message' => 'reCAPTCHA verification failed. Please try again.']);
            return;
        }
    }

    $config_mail = config_item('MAIL');

    try {
        $this->email->initialize([
            'protocol'    => $config_mail['ENABLE_SMTP'] ? 'smtp' : 'mail',
            'smtp_host'   => $config_mail['SMTP_HOST'],
            'smtp_user'   => $config_mail['SMTP_USER'],
            'smtp_pass'   => $config_mail['SMTP_PASSWORD'],
            'smtp_port'   => $config_mail['SMTP_PORT'],
            'smtp_crypto' => $config_mail['SMTP_SECURE'],
            'mailtype'    => 'html',
            'charset'     => 'utf-8',
            'newline'     => "\r\n"
        ]);
    }catch (Exception $e) {
        log_message('error', 'Email init failed: ' . $e->getMessage());
        ob_end_clean();
        echo json_encode(['status' => 'error', 'message' => 'Email configuration error. Please try again.']);
        return;
    }

    $contact_name    = $this->input->post('contact_name');
    $company_name    = $this->input->post('company_name');
    $contact_email   = $this->input->post('contact_email');
    $contact_number  = $this->input->post('contact_number');
    $contact_subject = $this->input->post('contact_subject');
    $message         = $this->input->post('message');

    $subject = config_item('WEBSITE_TITLE') . ' | ' . htmlspecialchars($contact_subject);

    $body = '
    <div style="background:#f5f7fa; padding:30px; font-family:Arial, sans-serif;">
        <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
            <div style="background:#4e73df; padding:20px; text-align:center; color:#ffffff;">
                <h2 style="margin:0;">New Contact Submission</h2>
            </div>
            <div style="padding:25px; color:#333333; font-size:15px; line-height:1.6;">
                <p><strong style="color:#4e73df;">Name:</strong> '      . htmlspecialchars($contact_name)    . '</p>
                <p><strong style="color:#4e73df;">Company:</strong> '   . htmlspecialchars($company_name)    . '</p>
                <p><strong style="color:#4e73df;">Email:</strong> '     . htmlspecialchars($contact_email)   . '</p>
                <p><strong style="color:#4e73df;">Phone:</strong> '     . htmlspecialchars($contact_number)  . '</p>
                <p><strong style="color:#4e73df;">Subject:</strong> '   . htmlspecialchars($contact_subject) . '</p>
                <p><strong style="color:#4e73df;">Message:</strong><br>' . nl2br(htmlspecialchars($message)) . '</p>
            </div>
            <div style="background:#f0f0f0; padding:15px; text-align:center; font-size:13px; color:#888;">
                This message was sent from <strong>' . config_item('WEBSITE_TITLE') . '</strong>.
            </div>
        </div>
    </div>';

    $cc_emails = array_unique($cc_emails);
    $cc_emails = array_diff($cc_emails, [$contact_email]);
    $cc_emails = array_values($cc_emails);

    $mail_to = array_shift($cc_emails);

    $this->email->from($config_mail['FROM_EMAIL'], $config_mail['FROM_NAME']);
    $this->email->reply_to($contact_email, $contact_name);
    $this->email->to($mail_to);

    if (!empty($cc_emails)) {
        $this->email->cc($cc_emails);
    }

    $this->email->subject($subject);
    $this->email->message($body);

   try {
    if ($this->email->send()) {
        ob_end_clean();
        echo json_encode(['status' => 'success', 'message' => 'Your details have been submitted successfully!']);
    } else {
        $debug = $this->email->print_debugger();
        log_message('error', $debug);
        ob_end_clean();
        echo json_encode([
            'status'  => 'error',
            'message' => 'Error occurred while sending. Please try again.',
            'debug'   => $debug  // ← added this line
        ]);
    }
} catch (Exception $e) {
    log_message('error', 'Email send failed: ' . $e->getMessage());
    ob_end_clean();
    echo json_encode([
        'status'  => 'error',
        'message' => 'Error occurred while sending. Please try again.',
        'debug'   => $e->getMessage()  // ← added this line
    ]);
}
}

    public function getCaptcha($token)
    {
        $secret = config_item('SECRET_KEY');
        $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$token}");
        return json_decode($response);
    }
}
