<!-- Main Sidebar Container -->
<aside class="main-sidebar elevation-4 sidebar-dark-primary">
    <!-- Brand Logo --> 
    <a href="<?= site_url('panel/dashboard') ?>" class="brand-link navbar-light" style="height: 100%;padding:0.6rem;">
        <img src="<?= base_url('assets/web/img/logo.png') ?>" alt="<?= $website_title ?>" class="brand-image-icon elevation-3" style="height:25px !important; object-fit:contain;">
        <img src="<?= base_url('assets/web/img/') ?>logo.png" style="height:2rem;width:auto;" class="brand-text brand-image-logo" alt="<?= $website_title ?>" style="width:100px;height:150px !important; object-fit:contain;">
    </a>
    <!-- Sidebar -->
    <div class="sidebar os-host os-theme-light os-host-overflow os-host-overflow-y os-host-resize-disabled os-host-scrollbar-horizontal-hidden os-host-transition">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?= site_url('panel/dashboard') ?>" class="nav-link <?= $active_menu == 'dashboard' ? 'active' : '' ?>"> <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard </p>
                    </a>
                </li>

                 <!------------------------------------- CONTENT MANAGEMENT ------------------------------------->
                 <?php if (config_item('disable_lm_pages') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/page/') ?>" class="nav-link <?= $active_menu == 'page' || $active_menu == 'page' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-file-alt"></i>
                            <p>Content Management</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- Fornurses ------------------------------------->
                  <!-- <?php if (config_item('disable_lm_solution') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/product/all') ?>" class="nav-link <?= $active_menu == 'product' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-car"></i>
                            <p>Product</p>
                        </a>
                    </li>
                <?php endif; ?> -->
   <!-- ----------------------------------- Services -------------------------------------> 
                  <!-- <?php if (config_item('disable_lm_solution_category') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/solution_category/all') ?>" class="nav-link <?= $active_menu == 'solution_category' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-layer-group"></i>
                            <p>Tour Packages</p>
                        </a>
                    </li>
                <?php endif; ?>  -->

                 <!------------------------------------- solution ------------------------------------->
                  <!-- <?php if (config_item('disable_lm_solution') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/solution/all') ?>" class="nav-link <?= $active_menu == 'solution' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-lightbulb"></i>
                            <p>Tour Packages details</p>
                        </a>
                    </li>
                <?php endif; ?>   -->

              
               

                 <!------------------------------------- BLOG ------------------------------------->
                 <?php if (config_item('disable_lm_blog') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/blog/all') ?>" class="nav-link <?= $active_menu == 'blog' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-solar-panel"></i>
                            <p>Blog</p>
                        </a>
                    </li>
                <?php endif; ?>



                

                <!------------------------------------- TESTIMONIALS ------------------------------------->
                <?php if (config_item('disable_lm_testimonial') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/testimonial/all') ?>" class="nav-link <?= $active_menu == 'testimonial' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-marker"></i>
                            <p>Testimonials</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- JOB OPENING ------------------------------------->
                <?php if (config_item('disable_lm_jobs') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/jobs/all') ?>" class="nav-link <?= $active_menu == 'jobs' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-briefcase"></i>
                            <p>Job Openings</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- STATS ------------------------------------->
                <?php if (config_item('disable_lm_status_counter') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/status/all') ?>" class="nav-link <?= $active_menu == 'status' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-stopwatch"></i>
                            <p>Count</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- WHY WORK WITH US ------------------------------------->
                <?php if (config_item('disable_lm_why_work_with_us') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/why/all') ?>" class="nav-link <?= $active_menu == 'why_work_with_us' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-handshake"></i>
                            <p>Count</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- MENU ------------------------------------->
                <?php if (config_item('disable_lm_menu') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/menu/all') ?>" class="nav-link <?= $active_menu == 'menu' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-equals"></i>
                            <p>Menus</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- PROJECTS ------------------------------------->
                <?php if (config_item('disable_lm_news') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/news/all') ?>" class="nav-link <?= $active_menu == 'news' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-newspaper"></i>
                            <p>News</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- SERVICES ------------------------------------->
                <?php if (config_item('disable_lm_article') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/article/all') ?>" class="nav-link <?= $active_menu == 'article' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-briefcase"></i>
                            <p>Works</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- BIO ------------------------------------->
                <?php if (config_item('disable_lm_bio') != True) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/bio/all') ?>" class="nav-link <?= $active_menu == 'bio' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-wrench"></i>
                            <p>Company</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- LABELS ------------------------------------->
                <?php if (config_item('disable_lm_label') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/label/all') ?>" class="nav-link <?= $active_menu == 'label' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-map-signs"></i>
                            <p>Labels</p>
                        </a>
                    </li>
                <?php endif; ?>

              

                <!------------------------------------- SUBSCRIPTIONS ------------------------------------->
                <?php if (config_item('disable_lm_subscription') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/subscription/all') ?>" class="nav-link <?= $active_menu == 'subscription' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-link"></i>
                            <p>Subscriptions</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- FAQ'S ------------------------------------->
                <?php if (config_item('disable_lm_faq') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/faq/all') ?>" class="nav-link <?= $active_menu == 'faq' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-question"></i>
                            <p>FAQ's</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- TERMS OF SERVICES ------------------------------------->
                <?php if (config_item('disable_lm_termsofservice') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/terms/all') ?>" class="nav-link <?= $active_menu == 'terms_of_service' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-handshake"></i>
                            <p>Terms of Service</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- PRIVACY POLICY ------------------------------------->
                <?php if (config_item('disable_lm_privacypolicy') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/policy/all') ?>" class="nav-link <?= $active_menu == 'privacy_policy' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-question"></i>
                            <p>Privacy Policy</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- CANDIDATES ------------------------------------->
                <?php if (config_item('disable_lm_candidate') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/candidate/all') ?>" class="nav-link <?= $active_menu == 'candidate' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-user"></i>
                            <p>Job Candidates</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- BRANDS ------------------------------------->
                <!-- <?php if (config_item('disable_lm_brand') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/brand/all') ?>" class="nav-link <?= $active_menu == 'brand' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-cogs"></i>
                            <p>Car Process</p>
                        </a>
                    </li>
                <?php endif; ?> -->

                <!------------------------------------- PARTNERS ------------------------------------->
                <?php if (config_item('disable_lm_partner') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/partner/all') ?>" class="nav-link <?= $active_menu == 'partner' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-handshake"></i>
                            <p>Partners</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- COMPANIES ------------------------------------->
                <?php if (config_item('disable_lm_company') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/company/all') ?>" class="nav-link <?= $active_menu == 'company' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-building"></i>
                            <p>Recurring Earnings</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- ADVERTISEMENTS ------------------------------------->
                <?php if (config_item('disable_lm_advertisement') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/advertisement/all') ?>" class="nav-link <?= $active_menu == 'advertisement' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-certificate"></i>
                            <p>Advertisements</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- WHAT WE DO ------------------------------------->
                <?php if (config_item('disable_lm_career') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/career/all') ?>" class="nav-link <?= $active_menu == 'career' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-handshake"></i>
                            <p>Dartlane Holdings</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- MAIL ------------------------------------->
                <?php if (config_item('disable_lm_mail') != TRUE) : ?>
                    <li class="nav-item has-treeview <?= in_array($active_menu, array('mail_sample', 'mail_compose', 'mail_sent')) ? 'menu-open' : '' ?>">
                        <a href="#" class="nav-link <?= in_array($active_menu, array('mail_sample', 'mail_compose', 'mail_sent')) ? 'active text-danger' : '' ?>">
                            <i class="nav-icon fas fa-envelope"></i>
                            <p>
                                Mail <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= site_url('panel/mailer/compose') ?>" class="nav-link <?= $active_menu == 'mail_compose' ? 'active text-danger' : '' ?>"> <i class="fas fa-plus nav-icon"></i>
                                    <p>Compose</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('panel/mailer/sent') ?>" class="nav-link <?= $active_menu == 'mail_sent' ? 'active text-danger' : '' ?>"> <i class="fas fa-paper-plane nav-icon"></i>
                                    <p>Sent</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('panel/mailer/sample') ?>" class="nav-link <?= $active_menu == 'mail_sample' ? 'active text-danger' : '' ?>"> <i class="fas fa-envelope-open-text nav-icon"></i>
                                    <p>Sample</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <!------------------------------------- DISTRIBUTORS ------------------------------------->
                <?php if (config_item('disable_lm_distributors') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/distributor/all') ?>" class="nav-link <?= $active_menu == 'distributor' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-truck"></i>
                            <p>Distributors</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- OTHER DISTRIBUTORS ------------------------------------->
                <?php if (config_item('disable_lm_other_distributors') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/other_distributor/all') ?>" class="nav-link <?= $active_menu == 'other_distributor' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-truck-loading"></i>
                            <p>Other Distributors</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- ACCOUNT MANAGE ------------------------------------->
                <?php if (config_item('disable_lm_account_manage') != TRUE) : ?>
                    <li class="nav-item has-treeview <?= in_array($active_menu, array('accounts', 'groups', 'permissions')) ? 'menu-open' : '' ?>">
                        <a href="#" class="nav-link <?= in_array($active_menu, array('accounts', 'groups', 'permissions')) ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Account Management <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= site_url('panel/user/accounts') ?>" class="nav-link <?= $active_menu == 'accounts' ? 'active' : '' ?>"> <i class="fas fa-user-friends nav-icon"></i>
                                    <p>Accounts</p>
                                </a>
                            </li>
                            <?php if (config_item('disable_lm_account_groups') != TRUE) : ?>
                                <li class="nav-item">
                                    <a href="<?= site_url('panel/user/groups') ?>" class="nav-link <?= $active_menu == 'groups' ? 'active' : '' ?>"> <i class="fas fa-layer-group nav-icon"></i>
                                        <p>Groups</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (config_item('disable_lm_account_permissions') != TRUE) : ?>
                                <li class="nav-item">
                                    <a href="<?= site_url('panel/user/permissions') ?>" class="nav-link <?= $active_menu == 'permissions' ? 'active' : '' ?>"> <i class="fas fa-shield-alt nav-icon"></i>
                                        <p>Permissions</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <!------------------------------------- LANGUAGES ------------------------------------->
                <?php if (config_item('disable_lm_languages') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/language/all') ?>" class="nav-link <?= $active_menu == 'language' ? 'active' : '' ?>"> <i class="nav-icon fas fa-language nav-icon"></i>
                            <p>Languages</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- SOCIAL MEDIA ------------------------------------->
                <?php if (config_item('disable_lm_socialmedia') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/socialmedia/all') ?>" class="nav-link <?= $active_menu == 'socialmedia' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-comments nav-icon"></i>
                            <p>Social Media</p>
                        </a>
                    </li>
                <?php endif; ?>

             

    <!------------------------------------- service category ------------------------------------->
                 <!-- <?php if (config_item('disable_lm_service_category') != True) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/service_category/all') ?>" class="nav-link <?= $active_menu == 'service_category' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-layer-group"></i>
                            <p>Service Category</p>
                        </a>
                    </li>
                <?php endif; ?> -->
     <!-------------------------------------  ------------------------------------->
                 <!-- <?php if (config_item('disable_lm_service') != True) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/service/all') ?>" class="nav-link <?= $active_menu == 'service' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-lightbulb"></i>
                            <p>Service</p>
                        </a>
                    </li>
                <?php endif; ?> -->



                  <!------------------------------------- GALLERY ------------------------------------->
                <?php if (config_item('disable_lm_album') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/album/all') ?>" class="nav-link <?= $active_menu == 'album' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-film"></i>
                            <p>Gallery</p>
                        </a>
                    </li>
                <?php endif; ?>


                <!---------------------------------- CONTACTS ------------------------------------->
                <?php if (config_item('disable_lm_contact') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/contact/all') ?>" class="nav-link <?= $active_menu == 'contact' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-address-card nav-icon"></i>
                            <p>Contact</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!------------------------------------- SETTINGS ------------------------------------->
                <?php if (config_item('disable_lm_settings') != TRUE) : ?>
                    <li class="nav-item">
                        <a href="<?= site_url('panel/settings') ?>" class="nav-link <?= $active_menu == 'settings' ? 'active text-danger' : '' ?>"> <i class="nav-icon fas fa-cog nav-icon"></i>
                            <p> Settings</p>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
<script>

</script>