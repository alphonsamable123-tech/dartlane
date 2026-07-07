   <main>
      <!-- Page Banner -->
      <?php if (!empty($banners)): ?>
  <?php foreach ($banners as $banner): ?>

    <div class="page-banner overlay">

      <picture class="media media-bg">

         <source media="(max-width: 575px)" srcset="assets/img/banner/page-banner-575.jpg">
          <source media="(max-width: 991px)" srcset="assets/img/banner/page-banner-991.jpg">

        <img src="<?= base_url('assets/uploads/album/' . $banner->file) ?>"
             width="1920"
             height="520"
             loading="eager"
             alt="<?= htmlspecialchars($banner->title ?? 'Banner') ?>">
      </picture>

      <div class="page-banner-content">
        <div class="container text-center">

          <h1 class="heading text-80 fw-700" data-aos="fade-up">
            <?= htmlspecialchars($banner->title ?? '') ?>
          </h1>

          <ul class="breadcrumb list-unstyled"
              data-aos="fade-up"
              data-aos-delay="100">

            <li>
              <a href="<?= base_url() ?>" class="text text-18">
                Home
              </a>
            </li>

            <li>
              <svg width="8" height="12" viewBox="0 0 8 12" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M7.08929 5.40903C7.24552 5.5653 7.33328 5.77723 7.33328 5.9982C7.33328 6.21917 7.24552 6.43109 7.08929 6.58736L2.37512 11.3015C2.29825 11.3811 2.2063 11.4446 2.10463 11.4883C2.00296 11.532 1.89361 11.5549 1.78296 11.5559C1.67231 11.5569 1.56258 11.5358 1.46016 11.4939C1.35775 11.452 1.2647 11.3901 1.18646 11.3119C1.10822 11.2336 1.04634 11.1406 1.00444 11.0382C0.962537 10.9357 0.941453 10.826 0.942414 10.7154C0.943376 10.6047 0.966364 10.4954 1.01004 10.3937C1.05371 10.292 1.1172 10.2001 1.19679 10.1232L5.32179 5.9982L1.19679 1.8732C1.04499 1.71603 0.960996 1.50553 0.962894 1.28703C0.964793 1.06853 1.05243 0.859522 1.20694 0.705015C1.36145 0.550508 1.57046 0.462868 1.78896 0.460969C2.00745 0.45907 2.21795 0.543066 2.37512 0.694864L7.08929 5.40903Z"
                      fill="currentColor" />
              </svg>
            </li>

            <li>
              <span class="text text-18 active">
                <?= htmlspecialchars($banner->title ?? '') ?>
              </span>
            </li>

          </ul>

        </div>
      </div>

    </div>

  <?php endforeach; ?>
<?php endif; ?>

      <!-- Contact Form -->
      <div class="section-contact-form section-padding">
        <div class="container">
          <div class="contact-box radius18">
            <div class="grid max-xxl:grid-cols-2 xxl:flex product-grid justify-between xxl:gap-[30px]">
              <div class="max-lg:col-span-2 max-xxl:col-span-1 col-contact-content">
                <div class="section-headings">
                  <div class="subheading text-20 subheading-bg" data-aos="fade-up">
                    <svg class="icon icon-14" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewbox="0 0 14 14" fill="none">
                      <g clip-path="url(#clip0_9088_4143)">
                        <path d="M8.71401 5.28599C11.7514 5.4205 14 5.9412 14 7C14 8.0588 11.7514 8.5795 8.71401 8.71401C8.5795 11.7514 8.0588 14 7 14C5.9412 14 5.4205 11.7514 5.28599 8.71401C2.2486 8.5795 -1.33117e-07 8.0588 0 7C4.62818e-08 5.94119 2.2486 5.4205 5.28599 5.28599C5.4205 2.2486 5.9412 0 7 0C8.0588 0 8.5795 2.2486 8.71401 5.28599Z" fill="CurrentColor"></path>
                      </g>
                      <defs>
                        <clippath>
                          <rect width="14" height="14" fill="CurrentColor"></rect>
                        </clippath>
                      </defs>
                    </svg>
                    <span>Contact Us</span>
                    <svg class="icon icon-14" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewbox="0 0 14 14" fill="none">
                      <g clip-path="url(#clip0_9088_4143)">
                        <path d="M8.71401 5.28599C11.7514 5.4205 14 5.9412 14 7C14 8.0588 11.7514 8.5795 8.71401 8.71401C8.5795 11.7514 8.0588 14 7 14C5.9412 14 5.4205 11.7514 5.28599 8.71401C2.2486 8.5795 -1.33117e-07 8.0588 0 7C4.62818e-08 5.94119 2.2486 5.4205 5.28599 5.28599C5.4205 2.2486 5.9412 0 7 0C8.0588 0 8.5795 2.2486 8.71401 5.28599Z" fill="CurrentColor"></path>
                      </g>
                      <defs>
                        <clippath>
                          <rect width="14" height="14" fill="CurrentColor"></rect>
                        </clippath>
                      </defs>
                    </svg>
                  </div>
                  <h2 class="heading text-50" data-aos="fade-up">
                    <?= htmlspecialchars($contact_us->subtitle) ?>
                  </h2>
                  <p class="text text-18" data-aos="fade-up">
                    <?= htmlspecialchars($contact_us->short_desc) ?>
                  </p>
 
                   <div class="contact-info-list">
                  <div class="card-icon-text card-icon-text-horizontal" data-aos="fade-up">
                    <div class="svg-wrapper">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"></path></svg>
                    </div>
                    <div class="content">
                      <h2 class="heading text-16 fw-500">
                        Our Address
                      </h2>
                     <p class="text text-20">
  <?= htmlspecialchars($contact->address ?? '') ?>
</p>
                    </div>
                  </div>
                  <div class="card-icon-text card-icon-text-horizontal" data-aos="fade-up">
                    <div class="svg-wrapper">
                      <svg width="44" height="44" viewbox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M23.8337 3.67188C28.2097 3.67188 32.4066 5.41026 35.5009 8.50461C38.5953 11.599 40.3337 15.7958 40.3337 20.1719M23.8337 11.0052C26.2648 11.0052 28.5964 11.971 30.3155 13.6901C32.0346 15.4091 33.0003 17.7407 33.0003 20.1719M25.359 30.3799C25.7376 30.5538 26.1642 30.5935 26.5684 30.4925C26.9727 30.3915 27.3304 30.1559 27.5828 29.8244L28.2337 28.9719C28.5752 28.5165 29.0181 28.1469 29.5272 27.8923C30.0363 27.6377 30.5978 27.5052 31.167 27.5052H36.667C37.6395 27.5052 38.5721 27.8915 39.2597 28.5791C39.9473 29.2668 40.3337 30.1994 40.3337 31.1719V36.6719C40.3337 37.6443 39.9473 38.577 39.2597 39.2646C38.5721 39.9522 37.6395 40.3385 36.667 40.3385C27.9148 40.3385 19.5212 36.8618 13.3325 30.6731C7.14377 24.4844 3.66699 16.0907 3.66699 7.33854C3.66699 6.36608 4.0533 5.43345 4.74093 4.74582C5.42857 4.05818 6.3612 3.67188 7.33366 3.67188H12.8337C13.8061 3.67188 14.7387 4.05818 15.4264 4.74582C16.114 5.43345 16.5003 6.36608 16.5003 7.33854V12.8385C16.5003 13.4078 16.3678 13.9692 16.1132 14.4783C15.8587 14.9875 15.489 15.4303 15.0337 15.7719L14.1757 16.4154C13.8391 16.6724 13.6019 17.0379 13.5043 17.45C13.4067 17.8621 13.4548 18.2952 13.6403 18.6759C16.1459 23.765 20.2668 27.8807 25.359 30.3799Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
     <div class="content">
  <h2 class="heading text-16 fw-500">
    Call Us
  </h2>

  <?php
if (!empty($contact->phone)) {

    $phone_string = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $contact->phone));
    $phones = explode("\n", str_replace("\r", "", $phone_string));

    foreach ($phones as $phone) {
        $phone = trim($phone);

        if (!empty($phone)) {
            $telHref = preg_replace('/[^\d+]/', '', $phone);
?>
            <a href="tel:<?= htmlspecialchars($telHref) ?>"
               class="text text-20"
               style="display:block;"
               aria-label="Call us">
              <?= htmlspecialchars($phone) ?>
            </a>
<?php
        }
    }
}
?>
</div>           </div>
                  <div class="card-icon-text card-icon-text-horizontal" data-aos="fade-up">
                    <div class="svg-wrapper">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z"></path></svg>
                    </div>
                    <div class="content">
                      <h2 class="heading text-16 fw-500">
                        Email Us
                      </h2>
                      <a href="mailto:Dartlane@example.com" class="text text-20" aria-label="Email us">
                        <?= htmlspecialchars($contact->email ?? '') ?>
                      </a>
                    </div>
                  </div>
                </div>

                 
                </div>
              </div>
              <div class="max-lg:col-span-2 max-xxl:col-span-1 col-contact-form">
                <div class="contact-form-wrap radius18">
                  <div class="contact-form-headings">
                    <h2 class="heading text-32" data-aos="fade-up">
                      Get In Touch!
                    </h2>
                    <p class="text text-16" data-aos="fade-up">
                      Feel free to contact with us, we don't spam your email
                    </p>
                  </div>
                  <div id="response_message_div"></div>

<form name="contactForm" id="contact-form" method="post" action="#" class="form contact-form" data-aos="fade-up">

  <input type="hidden" name="g-recaptcha-response" id="recaptchaResponse">

  <div class="field">
    <label for="name" class="visually-hidden">
      Your Name
    </label>
    <input id="name" class="text text-16" type="text" placeholder="Your Name *" name="contact_name" required="">
  </div>

  <div class="field">
    <label for="company" class="visually-hidden">
      Company Name
    </label>
    <input id="company" class="text text-16" type="text" placeholder="Company Name *" name="company_name" required="">
  </div>

  <div class="field">
    <label for="email" class="visually-hidden">
      Email Here
    </label>
    <input id="email" class="text text-16" type="text" placeholder="Email Here *" name="contact_email" required="">
  </div>

  <div class="field">
    <label for="contact" class="visually-hidden">
      Phone Number
    </label>
    <input id="contact" class="text text-16" type="text" placeholder="Phone Number *" name="contact_number" required="">
  </div>

  <div class="field">
    <label for="subject" class="visually-hidden">
      Subject
    </label>
    <input id="subject" class="text text-16" type="text" placeholder="Subject *" name="contact_subject" required="">
  </div>

  <div class="field">
    <label for="message" class="visually-hidden">
      Your Comment
    </label>
    <textarea id="message" class="text text-16" rows="4" placeholder="Your Comment *" name="message" required=""></textarea>
  </div>

  <div class="form-button">
    <button type="submit" id="contactButton" class="button button--secondary" aria-label="Send Message">
      Send Message
      <span class="svg-wrapper">
        <svg class="icon-20" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M13.3365 7.84518L6.16435 15.0173L4.98584 13.8388L12.158 6.66667H5.83652V5H15.0032V14.1667H13.3365V7.84518Z" fill="currentColor"></path>
        </svg>
      </span>
    </button>
  </div>

</form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

       
    </main>


         <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>


<script src="https://www.google.com/recaptcha/api.js?render=<?= config_item('SITE_KEY'); ?>"></script>

<script>
$(document).ready(function () {

    grecaptcha.ready(function () {
        grecaptcha.execute("<?= config_item('SITE_KEY'); ?>", { action: "contact" })
            .then(function (token) {
                $("#recaptchaResponse").val(token);
            });
    });

    $("#contact-form").submit(function (e) {
        e.preventDefault();

        $('#contact-form .text').removeClass('is-valid is-invalid');

        var formData = {
            contact_name:    $('#name').val().trim(),
            company_name:    $('#company').val().trim(),
            contact_email:   $('#email').val().trim(),
            contact_number:  $('#contact').val().trim(),
            contact_subject: $('#subject').val().trim(),
            message:         $('#message').val().trim(),
            'g-recaptcha-response': $('#recaptchaResponse').val()
        };

        var isValid    = true;
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        var fields = [
            { id: 'name',    required: true },
            { id: 'company', required: true },
            { id: 'email',   required: true, regex: emailRegex },
            { id: 'contact', required: true },
            { id: 'subject', required: true },
            { id: 'message', required: true }
        ];

        fields.forEach(function (field) {
            var value = $('#' + field.id).val().trim();
            if (field.required && !value) {
                $('#' + field.id).addClass('is-invalid');
                isValid = false;
            } else if (field.regex && !field.regex.test(value)) {
                $('#' + field.id).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field.id).addClass('is-valid');
            }
        });

        if (!isValid) return;

        $('#contactButton').prop('disabled', true).html(
            'Sending... <span class="svg-wrapper"><svg class="icon-20" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3365 7.84518L6.16435 15.0173L4.98584 13.8388L12.158 6.66667H5.83652V5H15.0032V14.1667H13.3365V7.84518Z" fill="currentColor"></path></svg></span>'
        );

        $.ajax({
            url:      "<?= base_url('contact_us/send'); ?>",
            type:     "POST",
            data:     formData,
            dataType: "json",
            success: function (response) {

                $('#contactButton').prop('disabled', false).html(
                    'Send Message <span class="svg-wrapper"><svg class="icon-20" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3365 7.84518L6.16435 15.0173L4.98584 13.8388L12.158 6.66667H5.83652V5H15.0032V14.1667H13.3365V7.84518Z" fill="currentColor"></path></svg></span>'
                );

                if (response.status === "success") {

                    $("#response_message_div").html(
                        '<div style="margin:0 0 15px; padding:14px 18px; border-radius:8px; background:#d4edda; color:#155724; font-size:15px; font-family:Arial,sans-serif; border:1px solid #c3e6cb;">' +
                        '&#10003; ' + response.message +
                        '</div>'
                    );

                    $('#contact-form')[0].reset();
                    $('#contact-form .text').removeClass('is-valid is-invalid');

                    grecaptcha.execute("<?= config_item('SITE_KEY'); ?>", { action: "contact" })
                        .then(function (token) {
                            $("#recaptchaResponse").val(token);
                        });

                    setTimeout(function () {
                        $("#response_message_div").html('');
                    }, 5000);

                } else {

                    $("#response_message_div").html(
                        '<div style="margin:0 0 15px; padding:14px 18px; border-radius:8px; background:#f8d7da; color:#721c24; font-size:15px; font-family:Arial,sans-serif; border:1px solid #f5c6cb;">' +
                        '&#10007; ' + response.message +
                        '</div>'
                    );

                }
            },
            error: function () {

                $('#contactButton').prop('disabled', false).html(
                    'Send Message <span class="svg-wrapper"><svg class="icon-20" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3365 7.84518L6.16435 15.0173L4.98584 13.8388L12.158 6.66667H5.83652V5H15.0032V14.1667H13.3365V7.84518Z" fill="currentColor"></path></svg></span>'
                );

                $("#response_message_div").html(
                    '<div style="margin:0 0 15px; padding:14px 18px; border-radius:8px; background:#f8d7da; color:#721c24; font-size:15px; font-family:Arial,sans-serif; border:1px solid #f5c6cb;">' +
                    '&#10007; Something went wrong. Please try again.' +
                    '</div>'
                );

            }
        });
    });

    $('#name, #company, #email, #contact, #subject, #message').on('input change', function () {
        var value = $(this).val().trim();
        if ($(this).attr('id') === 'email') {
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailRegex.test(value)) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        } else {
            if (value) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        }
    });

});
</script>
