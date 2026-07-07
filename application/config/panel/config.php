<?php
$config['WEBSITE_TITLE'] = 'Dartlane';

$config['MAX_IMG_FILE_SIZE'] = 2048;          // 2MB
$config['MAX_PR_IMG_FILE_SIZE'] = 2048;
$config['MAX_IMG_FILE_SIZE_MSG'] = 'Maximum file size allowed 2MB';
$config['MAX_VIDEO_FILE_SIZE'] = 102400;      // 100MB
$config['MAX_VIDEO_FILE_SIZE_MSG'] = 'Maximum video size allowed 100MB';
$config['CURRENCY'] = 'AED';
$config['PANEL_EMAIL'] = 'alphonsa@virtualsystechnologies.com';
$config['LOGO_PATH'] = 'assets/web/images/logo.png';
$config['REST_PASSWORD_LINK'] = 'panel/user/reset_password';
$config['ACTIVATION_LINK'] = 'panel/user/activate';
#Google reCAPTCHA
$config['SITE_KEY'] = '6LflcTEtAAAAAI1x3Qc_JDdu_Kg5fLObXiLM4ewl';
$config['SECRET_KEY'] = '6LflcTEtAAAAAGWItLpkZs2IdHz9GuYhMN4aJZ_Q';

// Mail configuration
//$config['MAIL'] = array(
//    'FROM_NAME' => 'Waltz Solutions and Services',
//    'FROM_EMAIL' => 'waltz@show.yalla-web.com', // Your email address
//    'ENABLE_SMTP' => TRUE,
//    'SMTP_HOST' => 'mail.show.yalla-web.com',
//    'SMTP_PORT' => 465,
//    'SMTP_EMAIL' => 'waltz@show.yalla-web.com', // Same as FROM_EMAIL
//    'SMTP_PASSWORD' => 'eNZdJElOy8dH', // Password for the email account bCDx1vj0pzEq
//    'SMTP_SECURE' => 'ssl' // Port 465 typically uses SSL
//);

$config['MAIL'] = array(
    'FROM_NAME'    => 'Dartlane',
    'FROM_EMAIL'   => 'noreply@1sg.in',
    'ENABLE_SMTP'  => False,
    'SMTP_HOST'    => 'mail.1sg.in',
    'SMTP_PORT'    => 465,
    'SMTP_USER'    => 'noreply@1sg.in', 
    'SMTP_PASSWORD'=> 'Dev@#2047',
    'SMTP_SECURE'  => 'ssl'
);

