<?php
    namespace System\Libraries;
    
    $name = $settings['name'];
    $url = public_url();
    $logo = public_url(option('upload_folder') . 'settings/' . $settings['logo']);
    $description = $settings['about'];
    
    $address = $settings['address'];
    $parts = explode(',', $address);
    
    $phone = preg_replace('/^0/', '+84', $settings['phone_1']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Giới thiệu | <?= $settings['name']; ?></title>
    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    
    <meta name="description" content="Tìm hiểu về <?= $name; ?> – đơn vị cung cấp giải pháp học tập và công nghệ số hóa hàng đầu. Sứ mệnh, tầm nhìn và đội ngũ của chúng tôi.">
    <meta name="keywords" content="giới thiệu công ty, <?= $name; ?>, thông tin doanh nghiệp, sứ mệnh <?= $name; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= base_url('about'); ?>" />
    
    <!-- Open Graph -->
    <meta property="og:title" content="Giới thiệu về <?= $name; ?>" />
    <meta property="og:description" content="Câu chuyện thương hiệu, giá trị cốt lõi và hành trình phát triển của <?= $name; ?>." />
    <meta property="og:image" content="<?= $logo; ?>" />
    <meta property="og:url" content="<?= base_url('contact'); ?>" />
    <meta property="og:type" content="website" />
    <style>
        #mCSB_1_container {
            height: 100%;
        }
        
        .accordion-header {
            transition: background-image 0.3s ease, color 0.3s ease;
            cursor: pointer;
        }
        
        .accordion-header.active {
            background-image: linear-gradient(to right, #13b1cd, #ffffff);  /* Màu gradient từ #13b1cd sang trắng */
            color: #fff;  /* Đổi màu chữ thành trắng khi tiêu đề được chọn */
        }
        
        .accordion-content {
            max-height: 0; /* Đảm bảo phần tử bị ẩn khi đóng */
            overflow: hidden;
            opacity: 0;
            padding: 0 15px;
            transition: max-height 0.5s ease, opacity 0.5s ease;
        }
        
        .accordion-content.show {
            max-height: 500px; /* Thay đổi giá trị này tùy theo chiều cao nội dung của bạn */
            opacity: 1;
            padding: 15px; /* Hiển thị padding khi mở */
        }
        
        .accordion-content.hidden {
            display: none;
        }
    </style>
    
    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Organization",
          "name": "<?= $name ?>",
          "url": "<?= $url; ?>",
          "logo": "<?= $logo; ?>",
          "foundingDate": "<?= $settings['start_date']; ?>",
          "sameAs": [
               <?php foreach($socials as $social): ?>
                    <?php if($social['link'] != null): ?>
                        "<?= $social['link']; ?>",
                    <?php endif; ?>
                <?php endforeach;?>
          ],
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "<?= $phone; ?>",
            "contactType": "Customer Service",
            "areaServed": "VN",
            "availableLanguage": "Vietnamese"
          }
        }
    </script>


</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'layout_1',
                'active' => 'about',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== PAGE CONTENT ==========-->
          <div class="container g-padding-y-80--xs g-padding-y-125--sm">
                <div class="g-text-center--xs g-margin-t-50--xs g-margin-b-80--xs">
                    <h1 class="g-font-size-32--xs g-font-size-36--sm g-font-family--playfair">Giới thiệu về <?= $name; ?></h1>
                </div>
                <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                    <div class="col-sm-3 col-xs-6 g-hor-centered-row__col">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInLeft;">
                            <img class="img-responsive" src="<?= option('upload_folder'); ?>400x500/05.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-3 col-xs-6 g-hor-centered-row__col g-margin-b-60--xs g-margin-b-0--md">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">
                            <img class="img-responsive" src="<?= option('upload_folder'); ?>400x550/01.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                    <div class="col-sm-5 g-hor-centered-row__col">
                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $name; ?></p>
                        <h2 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs g-font-family--playfair">Giới thiệu</h2>
                        <?= $settings['description']; ?>
                    </div>
                </div>
    
                <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                    <div class="col-sm-3 col-xs-6 col-sm-push-6 g-hor-centered-row__col">
                        <div class="wow fadeInRight animated" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInRight;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x550/02.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-3 col-xs-6 col-sm-push-6 g-hor-centered-row__col g-margin-b-60--xs g-margin-b-0--md">
                        <div class="wow fadeInRight animated" data-wow-duration=".3" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInRight;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x500/06.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                    <div class="col-sm-5 col-sm-pull-7 g-hor-centered-row__col g-text-left--xs g-text-right--md">
                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $name; ?></p>
                        <h2 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs g-font-family--playfair">Sứ mệnh</h2>
                        <?php foreach($missions as $mission):?>
                            <?php if($mission != null): ?>
                                <p><?= $mission; ?></p>
                            <?php endif;?>
                        <?php endforeach;?>
                        
                    </div>
                </div>
                
                <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                    <div class="col-sm-3 col-xs-6 g-hor-centered-row__col">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInLeft;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x500/05.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-3 col-xs-6 g-hor-centered-row__col g-margin-b-60--xs g-margin-b-0--md">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x550/01.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                    <div class="col-sm-5 g-hor-centered-row__col">
                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $name; ?></p>
                        <h2 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs g-font-family--playfair">Giá trị cốt lõi</h2>
                         <?php foreach($values as $value):?>
                            <?php if($value != null): ?>
                                <p><?= $value; ?></p>
                            <?php endif;?>
                        <?php endforeach;?>
                    </div>
                </div>
    
                <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                    <div class="col-sm-3 col-xs-6 col-sm-push-6 g-hor-centered-row__col">
                        <div class="wow fadeInRight animated" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInRight;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x550/02.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-3 col-xs-6 col-sm-push-6 g-hor-centered-row__col g-margin-b-60--xs g-margin-b-0--md">
                        <div class="wow fadeInRight animated" data-wow-duration=".3" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInRight;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x500/06.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                    <div class="col-sm-5 col-sm-pull-7 g-hor-centered-row__col g-text-left--xs g-text-right--md">
                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $name; ?></p>
                        <h2 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs g-font-family--playfair">Tầm nhìn</h2>
                        <?php foreach($views as $view):?>
                            <?php if($view != null): ?>
                                <p><?= $view; ?></p>
                            <?php endif;?>
                        <?php endforeach;?>
                        
                    </div>
                </div>
                
                <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                    <div class="col-sm-3 col-xs-6 g-hor-centered-row__col">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInLeft;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x500/05.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-3 col-xs-6 g-hor-centered-row__col g-margin-b-60--xs g-margin-b-0--md">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x550/01.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                    <div class="col-sm-5 g-hor-centered-row__col">
                        <div class="g-margin-b-30--xs">
                            <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-15--xs">Cam kết</p>
                            <p>Khi tham gia học tại <?= $settings['name']; ?>, bạn không chỉ nhận được kiến thức chất lượng, mà còn nhận được sự đồng hành tận tâm từ đội ngũ giảng viên và hỗ trợ viên.</p>
                            <h2 class="g-font-size-32--xs g-font-size-36--sm g-font-family--playfair">Chúng tôi cam kết</h2>
                        </div>
                        <div class="row">
                            <ul class="list-unstyled col-xs-6 g-ul-li-tb-5--xs g-margin-b-20--xs g-margin-b-0--sm">
                                <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-check"></i>Học đến khi hiểu</li>
                                <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-check"></i>Hỗ trợ 1:1</li>
                                <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-check"></i>Cập nhật miễn phí</li>
                                <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-check"></i>Nội dung chuẩn</li>
                            </ul>
                            <ul class="list-unstyled col-xs-6 g-ul-li-tb-5--xs g-margin-b-20--xs g-margin-b-0--sm">
                                <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-check"></i>Cam kết đầu</li>
                                <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-check"></i>Chứng chỉ uy tín</li>
                                <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-check"></i>Cam kết hài lòng</li>
                                <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-check"></i>Bảo hành kiến thức</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="s-faq g-bg-color--sky-light g-margin-b-60--xs g-margin-b-100--md">
                    <div class="container g-padding-y-80--xs">
                        <div class="row">
                            <div class="col-sm-6 g-margin-b-60--xs">
                                <p class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair g-color--primary">Giấy phép</p>
                                <div class="space-y-4">
                                    <?php foreach($licenses as $key => $license):?>
                                        <div class="bg-white shadow-lg rounded-lg">
                                            <button id="licenseHeader<?=$key;?>" class="accordion-header w-full text-left p-4 text-md bg-gray-100 hover:bg-gray-200 rounded-t-lg focus:outline-none" onclick="toggleAccordion('licenseAccordion<?=$key;?>', 'licenseHeader<?=$key;?>')">
                                                <?= $license['name']; ?>
                                            </button>
                                            <div id="licenseAccordion<?=$key;?>" class="accordion-content hidden p-4">
                                                <ul>
                                                    <p><strong>Đơn vị cấp:</strong> <?= $license['by']; ?></p>
                                                    <p><strong>Số giấp phép:</strong> <?= $license['number']; ?></p>
                                                    <p><strong>Ngày cấp:</strong> <?= date("d/m/Y", strtotime($license['date'])); ?></p>
                                                    <p><strong>Mô tả:</strong> <?= $license['description']; ?></p>
                                                </ul>
                                            </div>
                                        </div>
                                    <?php endforeach;?>
                                </div>
                            </div>
                
                            <div class="col-sm-6">
                                <p class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair g-color--primary">Chương trình đào tạo</p>
                                <div class="space-y-4">
                                    <?php foreach($accreditations as $key => $accreditation):?>
                                        <div class="bg-white shadow-lg rounded-lg">
                                            <button id="accreditationHeader<?=$key;?>" class="accordion-header w-full text-left p-4 text-md bg-gray-100 hover:bg-gray-200 rounded-t-lg focus:outline-none" onclick="toggleAccordion('accreditationAccordion<?=$key;?>', 'accreditationHeader<?=$key;?>')">
                                                <?= $accreditation['name']; ?>
                                            </button>
                                            <div id="accreditationAccordion<?=$key;?>" class="accordion-content hidden p-4">
                                                <ul>
                                                    <p><strong>Loại:</strong> <?= $accreditation['type']; ?></p>
                                                    <p><strong>Tổ chức công nhận:</strong> <?= $accreditation['by']; ?></p>
                                                    <p><strong>Ngày công nhận:</strong> <?= date("d/m/Y", strtotime($accreditation['date'])); ?></p>
                                                    <p><strong>Mô tả:</strong> <?= $accreditation['description']; ?></p>
                                                </ul>
                                            </div>
                                        </div>
                                    <?php endforeach;?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>





                
                <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                    <div class="col-sm-3 col-xs-6 g-hor-centered-row__col">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInLeft;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x500/05.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-3 col-xs-6 g-hor-centered-row__col g-margin-b-60--xs g-margin-b-0--md">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">
                            <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>400x550/01.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                    <div class="col-sm-5 g-hor-centered-row__col">
                        <div class="g-margin-b-30--xs">
                            <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-15--xs">Lời khuyên</p>
                            <h2 class="g-font-size-32--xs g-font-size-36--sm g-font-family--playfair">Tại sao nên học tài chính từ sớm?</h2>
                            <p>Học tài chính từ sớm giúp bạn xây dựng nền tảng vững chắc trong quản lý tiền bạc, hiểu rõ về đầu tư và tiết kiệm, đồng thời phát triển thói quen tài chính thông minh, giúp đạt được tự do tài chính và giảm thiểu rủi ro tài chính trong tương lai.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container g-text-center--xs g-margin-b-40--xs">
               <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Hình ảnh lớp học</h2>
            </div>
            
            <div class="container g-margin-b-80--xs">
                <div id="js__grid-portfolio-gallery" class="cbp">
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item logos motion">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>400x500/01.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <div class="g-margin-b-25--xs">
                                    <h3 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h3>
                                    <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                                </div>
                                <li>
                                    <a href="<?= option('upload_folder'); ?>400x500/01.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item graphic">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>970x647/06.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h3 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h3>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>970x647/06.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item logos">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>400x500/02.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h4>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>400x500/02.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item motion graphic">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>400x550/01.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h4>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>400x550/01.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item logos graphic">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>970x647/09.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h4>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>970x647/09.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item motion graphic">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>970x647/04.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h4>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>970x647/04.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item logos">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>400x500/03.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h4>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>400x500/03.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item motion graphic">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>400x500/04.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h4>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>400x500/04.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item motion graphic">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>970x647/07.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h4>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>970x647/07.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Item -->
                    <div class="s-portfolio__item cbp-item motion graphic">
                        <div class="s-portfolio__img-effect">
                            <img loading="lazy" src="<?= option('upload_folder'); ?>970x647/05.jpg" alt="Portfolio Image">
                        </div>
                        <div class="s-portfolio__caption-hover--cc">
                            <div class="g-margin-b-25--xs">
                                <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs"><?= $settings['name']; ?></h4>
                                <p class="g-color--white-opacity">Hình ảnh lớp học</p>
                            </div>
                            <ul class="list-inline g-ul-li-lr-5--xs g-margin-b-0--xs">
                                <li>
                                    <a href="<?= option('upload_folder'); ?>970x647/05.jpg" class="cbp-lightbox s-icon s-icon--sm s-icon--white-bg g-radius--circle" data-title="<?= $settings['name']; ?>">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- End Item -->
                </div>
                <!-- End Portfolio Gallery -->
            </div>
        <?php
            Render::block('footer', [
                'layout' => 'layout_1',
                'active' => 'about',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>

        <script>
       function toggleAccordion(contentId, headerId) {
    var content = document.getElementById(contentId);
    var header = document.getElementById(headerId);

    // Kiểm tra xem nội dung của accordion có đang mở hay không
    if (content.classList.contains("show")) {
        // Nếu đang mở, thu nhỏ lại
        content.classList.remove("show");
        content.classList.add("hidden");  // Đảm bảo thêm lại lớp hidden khi đóng
        header.classList.remove("active"); // Xóa hiệu ứng gradient khi đóng
    } else {
        // Nếu đang đóng, mở ra
        content.classList.remove("hidden");  // Xóa lớp hidden để mở
        content.classList.add("show"); // Thêm lớp show khi mở
        header.classList.add("active"); // Thêm hiệu ứng gradient khi mở
    }
}




        </script>
            

    </body>
</html>

