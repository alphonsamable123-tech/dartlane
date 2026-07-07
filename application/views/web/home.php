
    
    <main>
      <!-- Hero Banner -->
    <div class="hero-slider with-floating-header with-fixed-bg">
   <div class="hero-slider with-floating-header with-fixed-bg">
    <?php if (!empty($home_banners)): ?>
        <?php foreach ($home_banners as $banner): ?>
            <div class="slider-card overlay">
                <picture class="slider-media">
                    <img src="<?= base_url('assets/uploads/album/' . $banner->file); ?>" width="1920" height="1000" loading="eager" alt="Hero Image">
                </picture>

                <div class="slider-content">
                    <div class="container height-100 flex items-center justify-center text-center">
                        <div class="content-box section-headings">
                            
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
                                <span><?= htmlspecialchars($banner->title ?? 'Default Subtitle') ?></span>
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

                            <h2 class="heading text-90 fw-700" data-aos="fade-up" data-aos-delay="100">
                                <?= htmlspecialchars($banner->subtitle) ?>
                            </h2>

                            <div class="text text-18" data-aos="fade-up" data-aos-delay="200">
                                <?= htmlspecialchars($banner->short_desc) ?>
                            </div>

                          
                            <div class="buttons" data-aos="fade-up" data-aos-delay="300">
                                  <a href="<?= base_url('about'); ?>" class="button button--secondary" aria-label="hero button">
                                      Learn More
                                    <span class="svg-wrapper">
                                        <svg class="icon-20" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M13.3365 7.84518L6.16435 15.0173L4.98584 13.8388L12.158 6.66667H5.83652V5H15.0032V14.1667H13.3365V7.84518Z" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                            

                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</div>

      

      <!-- Image Text -->
      <div class="image-text mt-100">
        <div class="container">
          <div class="grid lg:grid-cols-2 lg:gap-1 items-center">
            <div class="lg:col-span-1 col-span-2">
              <div class="media-wrap" data-aos="zoom-in-up">
                <img src="<?= base_url('assets/uploads/bio/'.$company->desc_img); ?>" width="992" height="863" loading="lazy" alt="Image">
              </div>
            </div>
            <div class="lg:col-span-1 col-span-2">
              <div class="content section-headings">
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
                  <span><?= htmlspecialchars($company->name) ?></span>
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
                <?= htmlspecialchars($company->subtitle) ?>
                </h2>
                <div class="text text-18" data-aos="fade-up">
                  <?= htmlspecialchars($company->short_desc) ?>
                </div>
              <?php if (!empty($company->description)) : ?>
  <ul class="text-lists list-unstyled">
    <?php
      $points = preg_split('/<br\s*\/?>/i', $company->description);
      foreach ($points as $point) :
        $point = trim(strip_tags($point));
        if ($point === '') continue;
    ?>
      <li class="text-item text text-18" data-aos="fade-up">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewbox="0 0 28 28" fill="none">
          <g clip-path="url(#clip0_9088_5324)">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.81362 13.0268C8.34112 12.7113 7.70994 12.783 7.31911 13.196C6.92886 13.6084 6.89211 14.2431 7.23336 14.6975L10.7334 19.3642C10.9445 19.6453 11.2712 19.8168 11.6229 19.8303C11.9741 19.8431 12.313 19.6972 12.5446 19.4324L20.7113 10.0991C21.1144 9.63883 21.0928 8.94525 20.6623 8.51008C20.2318 8.07492 19.5388 8.04692 19.0739 8.44475L11.5786 14.8696L8.81362 13.0268Z" fill="#ee9c35"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.9327 0.515625C6.52939 0.515625 0.519531 6.52549 0.519531 13.9288C0.519531 21.3321 6.52939 27.3419 13.9327 27.3419C21.336 27.3419 27.3458 21.3321 27.3458 13.9288C27.3458 6.52549 21.336 0.515625 13.9327 0.515625ZM13.9327 1.68166C20.6921 1.68166 26.1798 7.16938 26.1798 13.9288C26.1798 20.6882 20.6921 26.1759 13.9327 26.1759C7.17329 26.1759 1.68557 20.6882 1.68557 13.9288C1.68557 7.16938 7.17329 1.68166 13.9327 1.68166Z" fill="#ee9c35"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.13872 12.5389C8.42939 12.0658 7.48265 12.1731 6.89698 12.792C6.31073 13.4115 6.25648 14.363 6.76806 15.0449L10.2681 19.7115C10.5848 20.1339 11.0748 20.3905 11.6021 20.4104C12.1295 20.4302 12.6376 20.2109 12.9852 19.8142L21.1519 10.4809C21.7562 9.78965 21.7241 8.74956 21.0784 8.0974C20.4326 7.44465 19.3926 7.40205 18.6961 7.99938L11.5356 14.1366L9.13872 12.5389ZM8.4918 13.5096L11.2562 15.3529C11.4738 15.4976 11.7608 15.4801 11.9597 15.3103L19.455 8.88547C19.6871 8.68597 20.0342 8.70055 20.2495 8.91814C20.4647 9.13514 20.4752 9.48222 20.274 9.71264L12.1073 19.046C11.9912 19.1778 11.8221 19.2513 11.6459 19.2443C11.4703 19.2379 11.307 19.1521 11.2014 19.0116L7.7014 14.3449C7.53106 14.1174 7.54913 13.8006 7.74455 13.5941C7.93938 13.3876 8.25497 13.3521 8.4918 13.5096Z" fill="#ee9c35"></path>
          </g>
          <defs>
            <clippath>
              <rect width="28" height="28" fill="#ee9c35"></rect>
            </clippath>
          </defs>
        </svg>
        <?= htmlspecialchars($point) ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
                <div class="buttons" data-aos="fade-up">
                  <a href="<?= base_url('about'); ?>" class="button button--primary" aria-label="More About Us">
                    More About Us
                    <span class="svg-wrapper">
                      <svg class="icon-20" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3365 7.84518L6.16435 15.0173L4.98584 13.8388L12.158 6.66667H5.83652V5H15.0032V14.1667H13.3365V7.84518Z" fill="CurrentColor"></path>
                      </svg>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Multicolmun -->
      <div class="multicolumn multicolumn-page section-padding">
        <div class="container">
          <div class="multicolumn-header section-headings">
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
              <span> <?= htmlspecialchars($dartlaneheading->title) ?></span>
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
             <?= htmlspecialchars($dartlaneheading->subtitle) ?>
            </h2>
          </div>
          <div class="multicolumn-inner section-content">
         <div class="grid grid-cols-12 product-grid md:gap-1">
    <?php if (!empty($holdings)): ?>
        <?php foreach ($holdings as $index => $row): 
            // Calculate delay for AOS animation (e.g., 0, 200, 300...)
            $delay = ($index > 0) ? (($index % 2 == 0) ? '200' : '300') : '0';
            
            // Convert the DB description string (with <br />) into an array
            $list_items = explode('<br />', $row->description);
        ?>
            <div class="xl:col-span-4 md:col-span-6 col-span-12" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                <a class="multicolumn-card" href="#" aria-label="View Details">
                    <div class="card-icon">
                        <img src="<?= base_url('assets/uploads/career/' . $row->desc_img) ?>" alt="<?= strip_tags($row->title) ?>">
                    </div>
                    
                    <h2 class="heading text-28"><?= $row->title ?></h2>
                    
                    <div class="text text-16">
                        <?= $row->short_desc ?>
                    </div>
                    
                    <ul class="text-lists list-unstyled">
                        <?php foreach ($list_items as $item): ?>
                            <?php if (!empty(trim($item))): ?>
                                <li class="text-item text text-16 fw-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M18 13H13V18C13 18.2652 12.8946 18.5196 12.7071 18.7071C12.5196 18.8946 12.2652 19 12 19C11.7348 19 11.4804 18.8946 11.2929 18.7071C11.1054 18.5196 11 18.2652 11 18V13H6C5.73478 13 5.48043 12.8946 5.29289 12.7071C5.10536 12.5196 5 12.2652 5 12C5 11.7348 5.10536 11.4804 5.29289 11.2929C5.48043 11.1054 5.73478 11 6 11H11V6C11 5.73478 11.1054 5.48043 11.2929 5.29289C11.4804 5.10536 11.7348 5 12 5C12.2652 5 12.5196 5.10536 12.7071 5.29289C12.8946 5.48043 13 5.73478 13 6V11H18C18.2652 11 18.5196 11.1054 18.7071 11.2929C18.8946 11.4804 19 11.7348 19 12C19 12.2652 18.8946 12.5196 18.7071 12.7071C18.5196 12.8946 18.2652 13 18 13Z" fill="CurrentColor"></path>
                                    </svg>
                                    <?= trim($item) ?>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No services available at this time.</p>
    <?php endif; ?>
</div>
          </div>

           
        </div>
      </div>

      <!-- Text Banner -->
      <div class="text-banner">
        <div class="container-fluid">
          <div class="text-banner-inner radius18">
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
                <span>Recurring Earnings</span>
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
              <h2 class="heading text-80" data-aos="fade-up">
               <?= htmlspecialchars($recurring->company_name) ?>
              </h2>
             <p class="text text-24" data-aos="fade-up">
  <?= html_entity_decode($recurring->description, ENT_QUOTES, 'UTF-8') ?>
</p>
              <div class="buttons" data-aos="fade-up">
                <a href="#" class="button button--secondary" aria-label="See More Services">
                  Learn More
                  <span class="svg-wrapper">
                    <svg class="icon-20" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M13.3365 7.84518L6.16435 15.0173L4.98584 13.8388L12.158 6.66667H5.83652V5H15.0032V14.1667H13.3365V7.84518Z" fill="CurrentColor"></path>
                    </svg>
                  </span>
                  <span class="visually-hidden">To learn more about the service, click this button.</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Text Image -->
      <div class="text-image-sticky mt-100">
        <div class="container">
          <div class="section-headings section-headings-horizontal align-items-start overflow-hidden">
            <div class="section-headings-left">
              <h2 class="heading text-50" data-aos="fade-right">
               <?= $explore->title ?>
              </h2>
            </div>
            <div class="section-headings-right text text-18" data-aos="fade-left">
              <?= $explore->short_desc ?>
            </div>
          </div>
         <div class="section-content">

    <?php if(!empty($work)) : ?>
        <?php foreach($work as $row) : ?>

            <div class="image-text-card radius18">
                <div class="grid grid-cols-2 lg:gap-1 items-center product-grid">

                    <div class="lg:col-span-1 col-span-2">
                        <div class="content section-headings">

                            <div class="subheading text-20 subheading-bg" data-aos="fade-up">

                                <svg class="icon icon-14" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <path d="M8.71401 5.28599C11.7514 5.4205 14 5.9412 14 7C14 8.0588 11.7514 8.5795 8.71401 8.71401C8.5795 11.7514 8.0588 14 7 14C5.9412 14 5.4205 11.7514 5.28599 8.71401C2.2486 8.5795 0 8.0588 0 7C0 5.94119 2.2486 5.4205 5.28599 5.28599C5.4205 2.2486 5.9412 0 7 0C8.0588 0 8.5795 2.2486 8.71401 5.28599Z"
                                          fill="currentColor"/>
                                </svg>

                                <span><?= $row->title; ?></span>

                                <svg class="icon icon-14" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <path d="M8.71401 5.28599C11.7514 5.4205 14 5.9412 14 7C14 8.0588 11.7514 8.5795 8.71401 8.71401C8.5795 11.7514 8.0588 14 7 14C5.9412 14 5.4205 11.7514 5.28599 8.71401C2.2486 8.5795 0 8.0588 0 7C0 5.94119 2.2486 5.4205 5.28599 5.28599C5.4205 2.2486 5.9412 0 7 0C8.0588 0 8.5795 2.2486 8.71401 5.28599Z"
                                          fill="currentColor"/>
                                </svg>

                            </div>

                            <h2 class="heading text-50" data-aos="fade-up">
                                <?= $row->subtitle; ?>
                            </h2>

                            <div class="text text-18" data-aos="fade-up">
                                <?= $row->description; ?>
                            </div>

                            <div class="buttons" data-aos="fade-up">
                                <a href="#"
                                   class="button button--primary">

                                    Learn More

                                    <span class="svg-wrapper">
                                        <svg class="icon-20" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M13.3365 7.84518L6.16435 15.0173L4.98584 13.8388L12.158 6.66667H5.83652V5H15.0032V14.1667H13.3365V7.84518Z"
                                                  fill="currentColor"/>
                                        </svg>
                                    </span>

                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="lg:col-span-1 col-span-2">
                        <div class="media-wrap radius18" data-aos="zoom-in-up">

                            <img
                                src="<?= base_url('assets/uploads/article/'.$row->desc_img); ?>"
                                width="1000"
                                height="707"
                                loading="lazy"
                                alt="<?= $row->title; ?>">

                        </div>
                    </div>

                </div>
            </div>

        <?php endforeach; ?>
    <?php endif; ?>

</div>
      <!-- Featured Blog -->
 

<div class="featured-blog blog-style-3 mt-100 section-padding">
  <div class="container">

    <!-- Heading -->
    <div class="section-headings text-center">
      <div class="subheading subheading-bg text-20" data-aos="fade-up">
        <span>Our Blog</span>
      </div>
      <h2 class="heading text-50" data-aos="fade-up" data-aos-delay="50">
        Latest News From Us
      </h2>
    </div>

    <!-- Blog Content -->
<div class="section-content">
  <div class="grid grid-cols-12 md:gap-1 product-grid justify-center">

    <?php if (!empty($blog)): ?>
      <?php $delay = 0; ?>

      <?php foreach ($blog as $row): ?>

        <div class="col-span-12 md:col-span-6 lg:col-span-4"
             data-aos="fade-up"
             data-aos-delay="<?= $delay ?>">

          <div class="card-blog-list">

            <!-- Image -->
            <div class="card-blog-list-media radius18">
              <div class="media">
                <img src="<?= base_url('assets/uploads/blog/' . $row->desc_img) ?>"
                     alt="<?= htmlspecialchars($row->title) ?>"
                     width="1000"
                     height="707"
                     loading="lazy">
              </div>
            </div>

            <!-- Meta -->
            <div class="card-blog-meta">
              <div class="card-blog-meta-item text text-18">
                <?= htmlspecialchars($row->subtitle) ?>
              </div>

              <div class="card-blog-meta-item text text-18">
                 <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.1667 10.6667C13.3877 10.6667 13.5996 10.5789 13.7559 10.4226C13.9122 10.2663 14 10.0543 14 9.83333C14 9.61232 13.9122 9.40036 13.7559 9.24408C13.5996 9.0878 13.3877 9 13.1667 9C12.9457 9 12.7337 9.0878 12.5774 9.24408C12.4211 9.40036 12.3333 9.61232 12.3333 9.83333C12.3333 10.0543 12.4211 10.2663 12.5774 10.4226C12.7337 10.5789 12.9457 10.6667 13.1667 10.6667ZM13.1667 14C13.3877 14 13.5996 13.9122 13.7559 13.7559C13.9122 13.5996 14 13.3877 14 13.1667C14 12.9457 13.9122 12.7337 13.7559 12.5774C13.5996 12.4211 13.3877 12.3333 13.1667 12.3333C12.9457 12.3333 12.7337 12.4211 12.5774 12.5774C12.4211 12.7337 12.3333 12.9457 12.3333 13.1667C12.3333 13.3877 12.4211 13.5996 12.5774 13.7559C12.7337 13.9122 12.9457 14 13.1667 14ZM9.83333 9.83333C9.83333 10.0543 9.74554 10.2663 9.58926 10.4226C9.43297 10.5789 9.22101 10.6667 9 10.6667C8.77899 10.6667 8.56702 10.5789 8.41074 10.4226C8.25446 10.2663 8.16667 10.0543 8.16667 9.83333C8.16667 9.61232 8.25446 9.40036 8.41074 9.24408C8.56702 9.0878 8.77899 9 9 9C9.22101 9 9.43297 9.0878 9.58926 9.24408C9.74554 9.40036 9.83333 9.61232 9.83333 9.83333ZM9.83333 13.1667C9.83333 13.3877 9.74554 13.5996 9.58926 13.7559C9.43297 13.9122 9.22101 14 9 14C8.77899 14 8.56702 13.9122 8.41074 13.7559C8.25446 13.5996 8.16667 13.3877 8.16667 13.1667C8.16667 12.9457 8.25446 12.7337 8.41074 12.5774C8.56702 12.4211 8.77899 12.3333 9 12.3333C9.22101 12.3333 9.43297 12.4211 9.58926 12.5774C9.74554 12.7337 9.83333 12.9457 9.83333 13.1667ZM4.83333 10.6667C5.05435 10.6667 5.26631 10.5789 5.42259 10.4226C5.57887 10.2663 5.66667 10.0543 5.66667 9.83333C5.66667 9.61232 5.57887 9.40036 5.42259 9.24408C5.26631 9.0878 5.05435 9 4.83333 9C4.61232 9 4.40036 9.0878 4.24408 9.24408C4.0878 9.40036 4 9.61232 4 9.83333C4 10.0543 4.0878 10.2663 4.24408 10.4226C4.40036 10.5789 4.61232 10.6667 4.83333 10.6667ZM4.83333 14C5.05435 14 5.26631 13.9122 5.42259 13.7559C5.57887 13.5996 5.66667 13.3877 5.66667 13.1667C5.66667 12.9457 5.57887 12.7337 5.42259 12.5774C5.26631 12.4211 5.05435 12.3333 4.83333 12.3333C4.61232 12.3333 4.40036 12.4211 4.24408 12.5774C4.0878 12.7337 4 12.9457 4 13.1667C4 13.3877 4.0878 13.5996 4.24408 13.7559C4.40036 13.9122 4.61232 14 4.83333 14Z" fill="currentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.83268 0.453125C4.99844 0.453125 5.15741 0.518973 5.27462 0.636183C5.39183 0.753394 5.45768 0.912365 5.45768 1.07812V1.71396C6.00935 1.70312 6.61685 1.70312 7.28518 1.70312H10.7127C11.3818 1.70312 11.9893 1.70312 12.541 1.71396V1.07812C12.541 0.912365 12.6069 0.753394 12.7241 0.636183C12.8413 0.518973 13.0003 0.453125 13.166 0.453125C13.3318 0.453125 13.4907 0.518973 13.608 0.636183C13.7252 0.753394 13.791 0.912365 13.791 1.07812V1.76729C14.0077 1.78396 14.2127 1.80479 14.4068 1.83063C15.3835 1.96229 16.1743 2.23896 16.7985 2.86229C17.4218 3.48646 17.6985 4.27729 17.8302 5.25396C17.9577 6.20396 17.9577 7.41646 17.9577 8.94812V10.7081C17.9577 12.2398 17.9577 13.4531 17.8302 14.4023C17.6985 15.379 17.4218 16.1698 16.7985 16.794C16.1743 17.4173 15.3835 17.694 14.4068 17.8256C13.4568 17.9531 12.2443 17.9531 10.7127 17.9531H7.28602C5.75435 17.9531 4.54102 17.9531 3.59185 17.8256C2.61518 17.694 1.82435 17.4173 1.20018 16.794C0.576849 16.1698 0.300182 15.379 0.168516 14.4023C0.0410156 13.4523 0.0410156 12.2398 0.0410156 10.7081V8.94812C0.0410156 7.41646 0.0410156 6.20312 0.168516 5.25396C0.300182 4.27729 0.576849 3.48646 1.20018 2.86229C1.82435 2.23896 2.61518 1.96229 3.59185 1.83063C3.78602 1.80479 3.99185 1.78396 4.20768 1.76729V1.07812C4.20768 0.912365 4.27353 0.753394 4.39074 0.636183C4.50795 0.518973 4.66692 0.453125 4.83268 0.453125ZM3.75768 3.06979C2.92018 3.18229 2.43685 3.39396 2.08435 3.74646C1.73185 4.09896 1.52018 4.58229 1.40768 5.42062C1.38852 5.56229 1.37268 5.71229 1.35935 5.86979H16.6393C16.626 5.71146 16.6102 5.56229 16.591 5.41979C16.4785 4.58229 16.2668 4.09896 15.9143 3.74646C15.5618 3.39396 15.0785 3.18229 14.2402 3.06979C13.3843 2.95479 12.2552 2.95312 10.666 2.95312H7.33268C5.74352 2.95312 4.61518 2.95479 3.75768 3.06979ZM1.29102 8.99479C1.29102 8.28312 1.29102 7.66396 1.30185 7.11979H16.6968C16.7077 7.66396 16.7077 8.28312 16.7077 8.99479V10.6615C16.7077 12.2506 16.706 13.3798 16.591 14.2365C16.4785 15.074 16.2668 15.5573 15.9143 15.9098C15.5618 16.2623 15.0785 16.474 14.2402 16.5865C13.3843 16.7015 12.2552 16.7031 10.666 16.7031H7.33268C5.74352 16.7031 4.61518 16.7015 3.75768 16.5865C2.92018 16.474 2.43685 16.2623 2.08435 15.9098C1.73185 15.5573 1.52018 15.074 1.40768 14.2356C1.29268 13.3798 1.29102 12.2506 1.29102 10.6615V8.99479Z" fill="currentColor"></path>
                      </svg>
                <?= date("F j, Y", strtotime($row->project_date)) ?>
              </div>
            </div>

            <!-- Title -->
            <h2 class="card-blog-heading heading text-22">
              <a href="#">
                <?= htmlspecialchars($row->short_desc) ?>
              </a>
            </h2>

            <!-- Short Description -->
            <p>
              <?= htmlspecialchars($row->description) ?>
            </p>

          </div>
        </div>

        <?php $delay += 100; ?>
      <?php endforeach; ?>

    <?php else: ?>
      <p>No blogs found.</p>
    <?php endif; ?>

  </div>

  <!-- Button -->
  <div class="buttons buttons-discover" data-aos="fade-up" data-aos-delay="100">
    <a href="#" class="button button--primary">
      Discover More
    </a>
  </div>

</div>
  </div>
</div>

      <!-- Contact Form -->
      <div class="section-contact-form without-box-shadow section-padding">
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
                    <span> <?= $contact->title ?></span>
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
                    <?= $contact->subtitle ?>
                  </h2>
                  <p class="text text-18" data-aos="fade-up">
                   <?= $contact->short_desc ?>
                  </p>

                  <div class="card-icon-text card-icon-text-horizontal">
                    <div class="svg-wrapper" data-aos="fade-up">
                      <svg viewbox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="80" height="80" rx="10" fill="#1c2539"></rect>
                        <path d="M47.7344 18C47.2598 18 46.875 18.3848 46.875 18.8594V22.8125C46.875 23.287 47.2598 23.6719 47.7344 23.6719C48.2089 23.6719 48.5938 23.287 48.5938 22.8125V18.8594C48.5938 18.3848 48.2089 18 47.7344 18Z" fill="white"></path>
                        <path d="M27.9688 44.8125C27.4944 44.8125 27.1094 45.1975 27.1094 45.6719C27.1094 46.1463 27.4944 46.5312 27.9688 46.5312C28.4431 46.5312 28.8281 46.1463 28.8281 45.6719C28.8281 45.1975 28.4431 44.8125 27.9688 44.8125Z" fill="white"></path>
                        <path d="M59.7656 43.0938C59.7656 41.1983 58.2236 39.6562 56.3281 39.6562H49.9127C50.9059 37.1122 51.3079 34.1178 51.2304 31.4523C51.2156 30.9436 51.1961 30.6495 51.1697 30.4643C51.1253 28.6074 49.6006 27.1094 47.7344 27.1094C45.8389 27.1094 44.2969 28.6514 44.2969 30.5469V31.4062C44.2969 36.8415 37.3175 39.8952 32.0504 41.2048C31.6522 40.2943 30.7432 39.6562 29.6875 39.6562H21.0938C20.6192 39.6562 20.2344 40.0411 20.2344 40.5156V61.1406C20.2344 61.6152 20.6192 62 21.0938 62H29.6875C30.7361 62 31.6399 61.3703 32.0423 60.4695C32.4784 60.5814 32.8833 60.6871 33.257 60.7848C36.2575 61.5684 37.9103 62 41.9302 62H51.1719C53.0673 62 54.6094 60.4579 54.6094 58.5625C54.6094 57.8557 54.3948 57.1983 54.0276 56.6514C55.3551 56.1871 56.3281 54.9187 56.3281 53.4062C56.3281 52.7021 56.1188 52.0425 55.7527 51.4931C57.0744 51.028 58.0469 49.7625 58.0469 48.25C58.0469 47.5432 57.8323 46.8858 57.4651 46.3389C58.7926 45.8746 59.7656 44.6062 59.7656 43.0938ZM30.5469 59.4219C30.5469 59.8957 30.1614 60.2812 29.6875 60.2812H21.9531V41.375H29.6875C30.1614 41.375 30.5469 41.7605 30.5469 42.2344V59.4219ZM56.3281 44.8125C54.4849 44.8125 54.0455 44.8125 52.0312 44.8125C51.5567 44.8125 51.1719 45.1973 51.1719 45.6719C51.1719 46.1464 51.5567 46.5312 52.0312 46.5312H54.6094C55.5571 46.5312 56.3281 47.3023 56.3281 48.25C56.3281 49.1993 55.5586 49.9688 54.6094 49.9688H50.3125C49.838 49.9688 49.4531 50.3536 49.4531 50.8281C49.4531 51.3027 49.838 51.6875 50.3125 51.6875H52.8906C53.8271 51.6875 54.6094 52.4356 54.6094 53.4062C54.6094 54.3555 53.8399 55.125 52.8906 55.125C51.0474 55.125 50.608 55.125 48.5938 55.125C48.1192 55.125 47.7344 55.5098 47.7344 55.9844C47.7344 56.4589 48.1192 56.8438 48.5938 56.8438H51.1719C52.1196 56.8438 52.8906 57.6148 52.8906 58.5625C52.8906 59.5102 52.1196 60.2812 51.1719 60.2812H41.9302C38.1311 60.2812 36.6473 59.8938 33.6913 59.1218C33.2583 59.0087 32.7833 58.8847 32.2656 58.7527V42.924C38.4847 41.4426 46.0156 37.8267 46.0156 31.4062V30.5469C46.0156 29.5992 46.7867 28.8281 47.7344 28.8281C48.6804 28.8281 49.4513 29.598 49.4531 30.5442V30.5469C49.4531 30.9204 49.9193 35.504 48.0501 39.6562H45.1562C44.6817 39.6562 44.2969 40.0411 44.2969 40.5156C44.2969 40.9902 44.6817 41.375 45.1562 41.375C45.7564 41.375 55.3486 41.375 56.3281 41.375C57.2758 41.375 58.0469 42.146 58.0469 43.0938C58.0469 44.043 57.2774 44.8125 56.3281 44.8125Z" fill="white"></path>
                        <path d="M27.9688 48.25C27.4942 48.25 27.1094 48.6348 27.1094 49.1094V55.9844C27.1094 56.4589 27.4942 56.8438 27.9688 56.8438C28.4433 56.8438 28.8281 56.4589 28.8281 55.9844V49.1094C28.8281 48.6348 28.4433 48.25 27.9688 48.25Z" fill="white"></path>
                        <path d="M40.8594 28.8281H37.4219C36.9473 28.8281 36.5625 29.213 36.5625 29.6875C36.5625 30.162 36.9473 30.5469 37.4219 30.5469H40.8594C41.3339 30.5469 41.7188 30.162 41.7188 29.6875C41.7188 29.213 41.3339 28.8281 40.8594 28.8281Z" fill="white"></path>
                        <path d="M58.0469 28.8281H54.6094C54.1348 28.8281 53.75 29.213 53.75 29.6875C53.75 30.162 54.1348 30.5469 54.6094 30.5469H58.0469C58.5214 30.5469 58.9062 30.162 58.9062 29.6875C58.9062 29.213 58.5214 28.8281 58.0469 28.8281Z" fill="white"></path>
                        <path d="M55.6337 21.7907C55.298 21.4552 54.754 21.4552 54.4182 21.7907L51.988 24.2209C51.6524 24.5565 51.6524 25.1007 51.988 25.4363C52.3238 25.7719 52.8677 25.7718 53.2034 25.4363L55.6337 23.0061C55.9692 22.6705 55.9692 22.1264 55.6337 21.7907Z" fill="white"></path>
                        <path d="M43.4813 24.2209L41.0511 21.7907C40.7154 21.4552 40.1714 21.4552 39.8357 21.7907C39.5001 22.1263 39.5001 22.6704 39.8357 23.0061L42.2659 25.4363C42.6017 25.7719 43.1456 25.7718 43.4813 25.4363C43.8169 25.1007 43.8169 24.5566 43.4813 24.2209Z" fill="white"></path>
                      </svg>
                    </div>
                    <div class="content">
                      <h2 class="heading text-24 fw-700" data-aos="fade-up">
                       <?= $project->title ?>
                      </h2>
                      <p class="text text-16" data-aos="fade-up">
                       <?= $project->short_desc ?>
                      </p>
                    </div>
                  </div>
                  <div class="card-icon-text card-icon-text-horizontal">
                    <div class="svg-wrapper" data-aos="fade-up">
                      <svg viewbox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="80" height="80" rx="10" fill="#1c2539"></rect>
                        <path d="M40.7812 51.7188C40.7812 52.1503 40.4315 52.5 40 52.5C39.5685 52.5 39.2188 52.1503 39.2188 51.7188C39.2188 51.2872 39.5685 50.9375 40 50.9375C40.4315 50.9375 40.7812 51.2872 40.7812 51.7188Z" fill="white"></path>
                        <path d="M57.4219 44.6875C57.4219 42.1027 55.3192 40 52.7344 40C50.1495 40 48.0469 42.1027 48.0469 44.6875C48.0469 47.2723 50.1495 49.375 52.7344 49.375C55.3192 49.375 57.4219 47.2723 57.4219 44.6875ZM52.7344 47.8125C51.0114 47.8125 49.6094 46.4105 49.6094 44.6875C49.6094 42.9645 51.0114 41.5625 52.7344 41.5625C54.4574 41.5625 55.8594 42.9645 55.8594 44.6875C55.8594 46.4105 54.4574 47.8125 52.7344 47.8125Z" fill="white"></path>
                        <path d="M52.7344 49.375C50.7657 49.375 48.8025 50.1923 47.4652 51.5173C45.705 49.2041 42.9907 47.8125 40 47.8125C37.1359 47.8125 34.3607 49.1193 32.5351 51.5173C31.1975 50.1926 29.2346 49.375 27.2656 49.375C23.3273 49.375 20 52.5949 20 56.4062V57.9688C20 58.4003 20.3497 58.75 20.7812 58.75H59.2188C59.6503 58.75 60 58.4003 60 57.9688V56.4062C60 52.5949 56.6727 49.375 52.7344 49.375ZM21.5625 56.4062C21.5625 53.4418 24.1742 50.9375 27.2656 50.9375C28.9572 50.9375 30.6348 51.687 31.6733 52.8784C30.9866 54.2047 30.625 55.683 30.625 57.1875H21.5625V56.4062ZM40 49.375C44.3472 49.375 47.8125 52.9022 47.8125 57.1875H32.1875C32.1875 52.8452 35.7236 49.375 40 49.375ZM58.4375 57.1875H49.375C49.375 55.683 49.0134 54.2047 48.3267 52.8784C49.3652 51.687 51.0428 50.9375 52.7344 50.9375C55.8258 50.9375 58.4375 53.4418 58.4375 56.4062V57.1875Z" fill="white"></path>
                        <path d="M31.9531 44.6875C31.9531 42.1027 29.8505 40 27.2656 40C24.6808 40 22.5781 42.1027 22.5781 44.6875C22.5781 47.2723 24.6808 49.375 27.2656 49.375C29.8505 49.375 31.9531 47.2723 31.9531 44.6875ZM27.2656 47.8125C25.5426 47.8125 24.1406 46.4105 24.1406 44.6875C24.1406 42.9645 25.5426 41.5625 27.2656 41.5625C28.9886 41.5625 30.3906 42.9645 30.3906 44.6875C30.3906 46.4105 28.9886 47.8125 27.2656 47.8125Z" fill="white"></path>
                        <path d="M46.25 41.5625C46.25 38.1161 43.4464 35.3125 40 35.3125C36.5536 35.3125 33.75 38.1161 33.75 41.5625C33.75 45.0089 36.5536 47.8125 40 47.8125C43.4464 47.8125 46.25 45.0089 46.25 41.5625ZM40 46.25C37.4152 46.25 35.3125 44.1473 35.3125 41.5625C35.3125 38.9777 37.4152 36.875 40 36.875C42.5848 36.875 44.6875 38.9777 44.6875 41.5625C44.6875 44.1473 42.5848 46.25 40 46.25Z" fill="white"></path>
                        <path d="M46.1828 25.7938C46.0909 25.5109 45.8465 25.3049 45.552 25.2621L42.1822 24.7729L40.6734 21.6882C40.5425 21.42 40.2703 21.25 39.9718 21.25C39.6734 21.25 39.4012 21.42 39.2699 21.6879L37.7614 24.7729L34.3917 25.2618C34.0972 25.3046 33.8528 25.5109 33.7609 25.7938C33.669 26.0767 33.7456 26.387 33.9587 26.5945L36.3988 28.9728L35.823 32.3312C35.7726 32.6242 35.8932 32.9205 36.1339 33.0951C36.3732 33.269 36.6918 33.2938 36.9567 33.1546L39.9718 31.5692L42.9882 33.1546C43.2513 33.2932 43.5702 33.27 43.8109 33.0951C44.0514 32.9202 44.172 32.6242 44.1216 32.3309L43.5451 28.9728L45.985 26.5945C46.198 26.387 46.2746 26.0767 46.1828 25.7938ZM42.1599 28.1406C41.9759 28.32 41.8917 28.5788 41.9353 28.8321L42.3135 31.0352L40.3353 29.9951C40.1076 29.8755 39.8357 29.8755 39.6081 29.9951L37.6305 31.0352L38.0083 28.8321C38.0517 28.5785 37.9674 28.32 37.7834 28.1406L36.1831 26.5808L38.3941 26.2598C38.6498 26.2228 38.8705 26.0617 38.9837 25.8298L39.9718 23.8095L40.9597 25.8298C41.0732 26.062 41.2939 26.2228 41.5493 26.2598L43.7606 26.5808L42.1599 28.1406Z" fill="white"></path>
                        <path d="M57.8602 31.6492C57.7683 31.3663 57.5238 31.1603 57.2294 31.1176L54.9463 30.7858L53.9255 28.7167C53.794 28.45 53.5227 28.2812 53.2251 28.2812C53.2251 28.2812 53.2251 28.2812 53.2248 28.2812C52.9276 28.2812 52.656 28.45 52.5245 28.7167L51.503 30.7858L49.2197 31.1176C48.9255 31.1603 48.6811 31.3663 48.5892 31.6492C48.4971 31.9321 48.5737 32.2424 48.7867 32.45L50.4386 34.061L50.0486 36.3345C49.9985 36.6275 50.1188 36.9235 50.3595 37.0984C50.6 37.2733 50.9189 37.2964 51.182 37.1582L53.2248 36.0849L55.2671 37.1582C55.5301 37.2964 55.8493 37.2733 56.0898 37.0984C56.3303 36.9238 56.4505 36.6275 56.4005 36.3345L56.0105 34.061L57.6627 32.45C57.8757 32.2424 57.952 31.9321 57.8602 31.6492ZM54.6259 33.2291C54.4416 33.4085 54.3576 33.667 54.4013 33.9203L54.5929 35.0385L53.5886 34.5108C53.3609 34.3912 53.089 34.3912 52.8617 34.5108L51.8564 35.0388L52.0484 33.9203C52.0917 33.667 52.0078 33.4085 51.8238 33.2291L51.0108 32.4362L52.1341 32.2733C52.3887 32.2363 52.6087 32.0764 52.7225 31.846L53.2248 30.8282L53.7268 31.8457C53.8407 32.0764 54.0607 32.2363 54.3152 32.2733L55.4386 32.4362L54.6259 33.2291Z" fill="white"></path>
                        <path d="M31.2977 31.6492C31.2058 31.3663 30.9613 31.1603 30.6669 31.1176L28.3838 30.7858L27.363 28.7167C27.2315 28.45 26.9602 28.2812 26.6626 28.2812C26.3651 28.2812 26.0935 28.45 25.962 28.7167L24.9405 30.7858L22.6572 31.1176C22.363 31.1603 22.1186 31.3663 22.0267 31.6492C21.9346 31.9321 22.0112 32.2424 22.2242 32.45L23.8761 34.061L23.4864 36.3345C23.436 36.6275 23.5566 36.9235 23.797 37.0984C24.0375 37.2733 24.3564 37.2964 24.6198 37.1582L26.6623 36.0849L28.7046 37.1582C28.9695 37.2974 29.2881 37.2723 29.5273 37.0984C29.7678 36.9238 29.8883 36.6275 29.838 36.3345L29.448 34.061L31.1002 32.45C31.3132 32.2424 31.3895 31.9321 31.2977 31.6492ZM28.0631 33.2291C27.8791 33.4085 27.7951 33.667 27.8385 33.9203L28.0304 35.0385L27.0258 34.5108C26.7984 34.3912 26.5265 34.3912 26.2992 34.5108L25.2936 35.0388L25.4856 33.9203C25.5292 33.667 25.445 33.4085 25.261 33.2291L24.448 32.4362L25.5716 32.2733C25.8258 32.2363 26.0459 32.0764 26.1597 31.846L26.662 30.8282L27.164 31.8457C27.2779 32.0764 27.4979 32.2363 27.7524 32.2733L28.8758 32.4362L28.0631 33.2291Z" fill="white"></path>
                        <path d="M43.4232 51.9566C43.0625 51.7195 42.5782 51.8199 42.3414 52.1806C42.1043 52.541 42.2047 53.0254 42.5654 53.2625C43.2877 53.737 43.8651 54.3986 44.235 55.1756C44.4199 55.5647 44.8856 55.731 45.276 55.5452C45.6657 55.36 45.8311 54.8936 45.6458 54.5042C45.1533 53.4691 44.3845 52.588 43.4232 51.9566Z" fill="white"></path>
                      </svg>
                    </div>
                    <div class="content">
                      <h2 class="heading text-24 fw-700" data-aos="fade-up">
                       <?= $client->title ?>
                      </h2>
                      <p class="text text-16" data-aos="fade-up">
                       <?= $client->short_desc ?>
                      </p>
                    </div>
                  </div>
                   <div class="card-icon-text card-icon-text-horizontal">
                    <div class="svg-wrapper" data-aos="fade-up">
                      <svg viewbox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="80" height="80" rx="10" fill="#1c2539"></rect>
                        <path d="M47.7344 18C47.2598 18 46.875 18.3848 46.875 18.8594V22.8125C46.875 23.287 47.2598 23.6719 47.7344 23.6719C48.2089 23.6719 48.5938 23.287 48.5938 22.8125V18.8594C48.5938 18.3848 48.2089 18 47.7344 18Z" fill="white"></path>
                        <path d="M27.9688 44.8125C27.4944 44.8125 27.1094 45.1975 27.1094 45.6719C27.1094 46.1463 27.4944 46.5312 27.9688 46.5312C28.4431 46.5312 28.8281 46.1463 28.8281 45.6719C28.8281 45.1975 28.4431 44.8125 27.9688 44.8125Z" fill="white"></path>
                        <path d="M59.7656 43.0938C59.7656 41.1983 58.2236 39.6562 56.3281 39.6562H49.9127C50.9059 37.1122 51.3079 34.1178 51.2304 31.4523C51.2156 30.9436 51.1961 30.6495 51.1697 30.4643C51.1253 28.6074 49.6006 27.1094 47.7344 27.1094C45.8389 27.1094 44.2969 28.6514 44.2969 30.5469V31.4062C44.2969 36.8415 37.3175 39.8952 32.0504 41.2048C31.6522 40.2943 30.7432 39.6562 29.6875 39.6562H21.0938C20.6192 39.6562 20.2344 40.0411 20.2344 40.5156V61.1406C20.2344 61.6152 20.6192 62 21.0938 62H29.6875C30.7361 62 31.6399 61.3703 32.0423 60.4695C32.4784 60.5814 32.8833 60.6871 33.257 60.7848C36.2575 61.5684 37.9103 62 41.9302 62H51.1719C53.0673 62 54.6094 60.4579 54.6094 58.5625C54.6094 57.8557 54.3948 57.1983 54.0276 56.6514C55.3551 56.1871 56.3281 54.9187 56.3281 53.4062C56.3281 52.7021 56.1188 52.0425 55.7527 51.4931C57.0744 51.028 58.0469 49.7625 58.0469 48.25C58.0469 47.5432 57.8323 46.8858 57.4651 46.3389C58.7926 45.8746 59.7656 44.6062 59.7656 43.0938ZM30.5469 59.4219C30.5469 59.8957 30.1614 60.2812 29.6875 60.2812H21.9531V41.375H29.6875C30.1614 41.375 30.5469 41.7605 30.5469 42.2344V59.4219ZM56.3281 44.8125C54.4849 44.8125 54.0455 44.8125 52.0312 44.8125C51.5567 44.8125 51.1719 45.1973 51.1719 45.6719C51.1719 46.1464 51.5567 46.5312 52.0312 46.5312H54.6094C55.5571 46.5312 56.3281 47.3023 56.3281 48.25C56.3281 49.1993 55.5586 49.9688 54.6094 49.9688H50.3125C49.838 49.9688 49.4531 50.3536 49.4531 50.8281C49.4531 51.3027 49.838 51.6875 50.3125 51.6875H52.8906C53.8271 51.6875 54.6094 52.4356 54.6094 53.4062C54.6094 54.3555 53.8399 55.125 52.8906 55.125C51.0474 55.125 50.608 55.125 48.5938 55.125C48.1192 55.125 47.7344 55.5098 47.7344 55.9844C47.7344 56.4589 48.1192 56.8438 48.5938 56.8438H51.1719C52.1196 56.8438 52.8906 57.6148 52.8906 58.5625C52.8906 59.5102 52.1196 60.2812 51.1719 60.2812H41.9302C38.1311 60.2812 36.6473 59.8938 33.6913 59.1218C33.2583 59.0087 32.7833 58.8847 32.2656 58.7527V42.924C38.4847 41.4426 46.0156 37.8267 46.0156 31.4062V30.5469C46.0156 29.5992 46.7867 28.8281 47.7344 28.8281C48.6804 28.8281 49.4513 29.598 49.4531 30.5442V30.5469C49.4531 30.9204 49.9193 35.504 48.0501 39.6562H45.1562C44.6817 39.6562 44.2969 40.0411 44.2969 40.5156C44.2969 40.9902 44.6817 41.375 45.1562 41.375C45.7564 41.375 55.3486 41.375 56.3281 41.375C57.2758 41.375 58.0469 42.146 58.0469 43.0938C58.0469 44.043 57.2774 44.8125 56.3281 44.8125Z" fill="white"></path>
                        <path d="M27.9688 48.25C27.4942 48.25 27.1094 48.6348 27.1094 49.1094V55.9844C27.1094 56.4589 27.4942 56.8438 27.9688 56.8438C28.4433 56.8438 28.8281 56.4589 28.8281 55.9844V49.1094C28.8281 48.6348 28.4433 48.25 27.9688 48.25Z" fill="white"></path>
                        <path d="M40.8594 28.8281H37.4219C36.9473 28.8281 36.5625 29.213 36.5625 29.6875C36.5625 30.162 36.9473 30.5469 37.4219 30.5469H40.8594C41.3339 30.5469 41.7188 30.162 41.7188 29.6875C41.7188 29.213 41.3339 28.8281 40.8594 28.8281Z" fill="white"></path>
                        <path d="M58.0469 28.8281H54.6094C54.1348 28.8281 53.75 29.213 53.75 29.6875C53.75 30.162 54.1348 30.5469 54.6094 30.5469H58.0469C58.5214 30.5469 58.9062 30.162 58.9062 29.6875C58.9062 29.213 58.5214 28.8281 58.0469 28.8281Z" fill="white"></path>
                        <path d="M55.6337 21.7907C55.298 21.4552 54.754 21.4552 54.4182 21.7907L51.988 24.2209C51.6524 24.5565 51.6524 25.1007 51.988 25.4363C52.3238 25.7719 52.8677 25.7718 53.2034 25.4363L55.6337 23.0061C55.9692 22.6705 55.9692 22.1264 55.6337 21.7907Z" fill="white"></path>
                        <path d="M43.4813 24.2209L41.0511 21.7907C40.7154 21.4552 40.1714 21.4552 39.8357 21.7907C39.5001 22.1263 39.5001 22.6704 39.8357 23.0061L42.2659 25.4363C42.6017 25.7719 43.1456 25.7718 43.4813 25.4363C43.8169 25.1007 43.8169 24.5566 43.4813 24.2209Z" fill="white"></path>
                      </svg>
                    </div>
                    <div class="content">
                      <h2 class="heading text-24 fw-700" data-aos="fade-up">
                         <?= $project->title ?>
                      </h2>
                      <p class="text text-16" data-aos="fade-up">
                        <?= $project->short_desc ?>
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="max-lg:col-span-2 max-xxl:col-span-1 col-contact-form">
                <div class="contact-form-wrap radius18">
                  <div class="contact-form-headings">
                    <h2 class="heading text-32" data-aos="fade-up">
                      Make an Appointment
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
            url:      "<?= base_url('Home/send'); ?>",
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

   
