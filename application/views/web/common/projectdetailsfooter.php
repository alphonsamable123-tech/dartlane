<section class="section_footer">
  <?php if(!empty($contact)) { foreach($contact as $row) { ?>

  <div class="w-layout-blockcontainer footer_container u-container w-container pt-5">

    <!--<a data-popup="" id="w-node-_37fce651-c60b-20ce-4bd6-b2b685c88f36-54db7b53" href="#" class="footer_button u-btn-square-l w-inline-block"><div class="button_square_fill black"></div><div class="button_square_l_icon w-embed"><svg class="button_square_l_icon" xmlns="http://www.w3.org/2000/svg" width="64" height="65" viewBox="0 0 64 65" fill="none">
  <mask id="mask0_509_603" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="64" height="65">
    <rect y="0.5" width="64" height="64" fill="currentColor"></rect>
  </mask>
  <g mask="url(#mask0_509_603)">
    <path d="M37.5997 56.5003L34.4217 53.3223L44.8217 42.945H13.333V11.167H17.7777V38.5003H44.8663L34.4663 28.1003L37.6217 24.9223L53.333 40.6337L37.5997 56.5003Z" fill="currentColor"></path>
  </g>
</svg></div>

<div class="button_square_text">Get in touch</div></a>-->

<img src="<?= base_url('assets/web/images/huge-logo.png')?>" loading="lazy"  alt="" class="footer_logo">

<div id="w-node-d78fd66e-d0f8-bd0d-eac0-97c454db7b5c-54db7b53" class="u-text-s">
  
    <div class="footer_sublist">


  <a href="services.html" class="footer_list_item">Our Services</a>

  <a href="<?= base_url('contact_us')?>" class="footer_list_item">Contact Us</a></div>

</div>


<div id="w-node-d78fd66e-d0f8-bd0d-eac0-97c454db7b5e-54db7b53" class="footer_list">

  <div class="footer_sublist u-text-s">
  <a href="<?= base_url('about')?>" class="footer_list_item">About Us</a>

  
</div>

 <div class="footer_sublist">

        <a href="mailto:<?= $row->email ?>" class="footer_list_item"><?= $row->email?></a>

        <a href="tel:<?= $row->phone ?>" class="footer_list_item"><?= $row->phone ?></a>

      </div>

  <div class="footer_sublist">

   <div> <a href="#" class="footer_list_item">Terms & conditions</a> </div>

  </div>

  </div>

    <div id="w-node-d78fd66e-d0f8-bd0d-eac0-97c454db7b6d-54db7b53" class="footer_list right">

      <div class="footer_sublist">

        <a href="<?= base_url('works')?>" class="footer_list_item u-text-s">Portfolio</a> </div>

  <div class="social-list">

      <a href="#" target="_blank" class="footer_list_item right"><img src="<?= base_url('assets/web/images/instagram.png')?>" alt="instagram"></a>
       <a href="#" target="_blank" class="footer_list_item right"><img src="<?= base_url('assets/web/images/facebook.png')?>" alt="facebook"></a>
        <a href="#" target="_blank" class="footer_list_item right"><img src="<?= base_url('assets/web/images/linkedin.png')?>" alt="linkedin"></a>
         <a href="#" target="_blank" class="footer_list_item right"><img src="<?= base_url('assets/web/images/behance.png')?>" alt="behance"></a>
          <a href="#" target="_blank" class="footer_list_item right"><img src="<?= base_url('assets/web/images/pinterest.png')?>" alt="pinterest"></a>
      

 </div>



    </div>



    </div>


<?php }} ?>

</section>


<section><div class="footer_line_inner"> <div class="Copyright-1"> <p>Copyright © 2026 designersity. <br>All rights reserved. Powered by arabinfotec</p> </div>  </div></section>

<div class="back-button"><a href="<?= base_url('works')?>"><img src="<?= base_url('assets/web/images/back.png') ?>"  alt="3d"></a></div>

<div class="cursor"><div data-w-id="1c3bfc1d-084f-0e44-e09b-f76d508c64d7" class="cursor_text_wrapper">

  <div class="cursor_text"><div>Action</div></div></div><div class="w-embed"><style>.cursor_text_wrapper:after { display: none; }</style></div></div><div class="buttons"><a id="w-node-_79d2fcbd-cdbe-af8b-5def-2333530ef028-530ef027" href="<?= base_url('works')?>" class="btn_work u-btn-round w-inline-block"><div class="u-btn-round-text">Portfolio</div></a>

<a data-popup="" id="#" href="<?= base_url('contact_us')?>" class="btn_cta u-btn-round w-inline-block"><div class="u-btn-round-text">Get in touch</div>


</a></div>

<!--
<div class="popup"><div class="popup_content"><a href="#" class="popup_close w-button">[Close]</a><h2 class="popup_title">When this one dropped into our inbox we were ecstatic</h2><a href="#" target="_blank" class="popup_call_button u-btn-round w-inline-block"><div class="u-text-s">Schedule a call</div><img src="images/67b5f5ce57e55dd646030a0f_arrow_outward_wh.svg" loading="lazy" alt="" class="u-icon16"></a><div class="divider_block"><div class="divider"></div><div class="divider_text">or</div></div><div class="popup_form_block w-form"><form id="wf-form-Subject" name="wf-form-Subject" data-name="Subject" method="get" data-wf-page-id="67b5e40b1b9d30208caed4df" data-wf-element-id="dcda4308-d2e3-2b23-ec79-04f1425af499"><input class="input w-input" maxlength="256" name="Name" data-name="Name" placeholder="Full name" type="text" id="Name" required=""><input class="input w-input" maxlength="256" name="Email" data-name="Email" placeholder="Email" type="email" id="Email" required=""><select id="Subject" name="Subject" data-name="Subject" required="" class="select w-select"><option value="Project">Project</option><option value="Careers">Careers</option><option value="Press">Press</option><option value="Collab">Collab</option><option value="Question">Question</option></select><input class="input w-input" maxlength="256" name="Message" data-name="Message" placeholder="Message" type="text" id="message" required=""><input type="submit" data-wait="Please wait..." class="popup_message_button u-btn-round w-button" value="Leave a message"><div class="form_warning">This site is protected by reCAPTCHA. Google Privacy Policy and Terms of service related to reCAPTCHA apply.</div></form><div class="popup_form_success u-text_s w-form-done"><div>Thank you. Your submission has been received.</div></div><div class="w-form-fail"><div class="u-text-s">Oops! Something went wrong while submitting the form.</div></div></div></div><div class="w-embed"><style>
  .popup { opacity: 0; visibility: hidden;}
  .popup.open { opacity: 1; }
  @media (max-width: 767px) and (min-width: 0px) { .popup_content { overflow-y: auto; }}
</style></div></div> -->


<script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=67b5e40b1b9d30208caed4c7" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

<script src="https://cdn.prod.website-files.com/67b5e40b1b9d30208caed4c7/js/webflow.b5181f97.3398072bcd3ab332.js" type="text/javascript"></script>

<script src="<?= base_url('assets/web/js/gsap.min.js')?>" type="text/javascript"></script>

<script src="<?= base_url('assets/web/js/ScrollTrigger.min.js')?>" type="text/javascript"></script>


<script src="<?= base_url('assets/web/js/CustomEase.min.js')?>" type="text/javascript"></script>

<script src="<?= base_url('assets/web/js/SplitText.min.js')?>" type="text/javascript"></script>

<script type="text/javascript">gsap.registerPlugin(ScrollTrigger,CustomEase,SplitText);</script><!-- Slider -->

<script src="<?= base_url('assets/web/js/swiper-bundle.min.js')?>" defer=""></script>
<!-- Accordion -->
<script src="<?= base_url('assets/web/js/accordion.min.js')?>" defer=""></script>
<!-- Lenis Smooth Scroll -->
<script src="<?= base_url('assets/web/js/lenis.min.js')?>" defer=""></script> 



<script src="<?= base_url('assets/web/js/script.js')?>" type="text/javascript"></script> 







</body></html>