<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact_us extends CO_Web_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Page_model', 'page_model');
        $this->load->model('Album_model', 'album_model');
        $this->load->model('Contact_model', 'contact_model');
         $this->load->model('Testimonial_model', 'testimonial_model');
        $this->load->model('File_model', 'file_model');
    }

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
    } catch (Exception $e) {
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

    public function index()
    {
      $this->data['banners']      = $this->file_model->get_all(3);
         $this->data['contact_us'] = $this->page_model->get(12);
        $this->data['testimonials'] = $this->testimonial_model->get_all();
        $this->data['contact']     = $this->contact_model->get(1); // ✅ add this
  
       
        $this->data['active_menu']  = 'contact_us';
        $this->data['site_content'] = 'contact_us';
      
        $this->load->view('web/content', $this->data);
    }
}