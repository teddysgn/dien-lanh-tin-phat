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
    <title>Dịch vụ | <?= $settings['name']; ?></title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"> -->
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
    <link rel="shortcut icon" href="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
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

    <link href="/public/assets/frontend/themify.css" rel="stylesheet" type="text/css"/>
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,400i|Montserrat:400,700" rel="stylesheet">

    <?= \System\Libraries\Render::renderAsset('head', 'frontend') ?>
    <style>
        #mCSB_1_container {
            height: 100%;
        }
        
        .cbp-caption-activeWrap * {
            color: rgb(255 255 255 / .8) !important;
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
        <header class="navbar-fixed-top s-header js__header-sticky js__header-overlay">
            <!-- Navbar -->
            <div class="s-header__navbar">
                <div class="s-header__container">
                    <div class="s-header__navbar-row">
                        <div class="s-header__navbar-row-col">
                            <!-- Logo -->
                            <div class="s-header__logo">
                                <a href="<?= base_url(); ?>" class="s-header__logo-link">
                                    <img width="40" class="s-header__logo-img s-header__logo-img-default" src="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>" alt="Logo">
                                    <img width="40" class="s-header__logo-img s-header__logo-img-shrink" src="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>" alt="Logo">
                                </a>
                            </div>
                            <!-- End Logo -->
                        </div>
                        <div class="s-header__navbar-row-col">
                            <!-- Trigger -->
                            <a href="javascript:void(0);" class="s-header__trigger s-header__trigger--dark js__trigger">
                                <span class="s-header__trigger-icon"></span>
                                <svg x="0rem" y="0rem" width="3.125rem" height="3.125rem" viewBox="0 0 54 54">
                                    <circle fill="transparent" stroke="#fff" stroke-width="1" cx="27" cy="27" r="25" stroke-dasharray="157 157" stroke-dashoffset="157"></circle>
                                </svg>
                            </a>
                            <!-- End Trigger -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Navbar -->

            <!-- Overlay -->
            <div class="s-header-bg-overlay js__bg-overlay">
                <!-- Nav -->
                <nav class="s-header__nav js__scrollbar">
                    <div class="container-fluid" style="height: 100%">
                        <!-- Menu List -->                                
                        <ul class="list-unstyled s-header__nav-menu">
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url()?>">Trang chủ</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('blog')?>">Tin tức</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('course')?>">Khóa học</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('teacher')?>">Giảng viên</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('about')?>">Giới thiệu</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('contact')?>">Liên hệ</a></li>
                        </ul>
                        <!-- End Menu List -->

                        <!-- Menu List -->                                
                         <ul class="list-unstyled s-header__nav-menu">
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('questions')?>">Hỏi đáp</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('policies')?>">Chính sách</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('terms')?>">Điều khoản</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('booking')?>">Đặt lịch</a></li>
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider -is-active" href="<?= base_url('service')?>">Dịch vụ</a></li>
                            
                            <?php if(Session::has('user_id')):?>
                                <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= user_url('profile')?>">Tài khoản</a></li>
                            <?php else: ?>
                                <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= user_url('login')?>">Đăng nhập</a></li>
                            <?php endif;?>
                        </ul> 
                        <!-- End Menu List -->
                    </div>
                </nav>
                <!-- End Nav -->
                
              

                <!-- Action -->
                <ul class="list-inline s-header__action s-header__action--rb">
                    <?php foreach($socials as $key => $social): ?>
                        <?php if($social['link'] != null): ?>
                            <li class="s-header__action-item">
                                <a class="s-header__action-link" href="<?= $social['link']; ?>">
                                    <img width="40" src="<?= option('upload_folder'); ?>socials/<?= $social['name'];?>.png">
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach;?>
                </ul>
                <!-- End Action -->
            </div>
            <!-- End Overlay -->
        </header>
        <!--========== END HEADER ==========-->

        <!--========== PAGE CONTENT ==========-->
          <div class="container g-padding-y-80--xs g-padding-y-125--sm">
                <div class="g-text-center--xs g-margin-t-50--xs g-margin-b-80--xs">
                    <h1 class="g-font-size-32--xs g-font-size-36--sm">Hành trình phát triển và sứ mệnh <br> của <?= $name; ?></h1>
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
                        <h2 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs">Giới thiệu</h2>
                        <p class="g-font-size-18--sm"><?= $settings['about']; ?></p>
                    </div>
                </div>
    
                <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                    <div class="col-sm-3 col-xs-6 col-sm-push-6 g-hor-centered-row__col">
                        <div class="wow fadeInRight animated" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInRight;">
                            <img class="img-responsive" src="<?= option('upload_folder'); ?>400x550/02.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-3 col-xs-6 col-sm-push-6 g-hor-centered-row__col g-margin-b-60--xs g-margin-b-0--md">
                        <div class="wow fadeInRight animated" data-wow-duration=".3" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInRight;">
                            <img class="img-responsive" src="<?= option('upload_folder'); ?>400x500/06.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                    <div class="col-sm-5 col-sm-pull-7 g-hor-centered-row__col g-text-left--xs g-text-right--md">
                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $name; ?></p>
                        <h2 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs">Sứ mệnh</h2>
                        <?php foreach($missions as $mission):?>
                            <?php if($mission != null): ?>
                                <p class="g-font-size-18--sm"><?= $mission; ?></p>
                            <?php endif;?>
                        <?php endforeach;?>
                        
                    </div>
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
                        <div class="g-margin-b-30--xs">
                            <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-15--xs">Cam kết</p>
                            <p>Khi tham gia học tại [Tên website], bạn không chỉ nhận được kiến thức chất lượng, mà còn nhận được sự đồng hành tận tâm từ đội ngũ giảng viên và hỗ trợ viên.</p>
                            <h2 class="g-font-size-32--xs g-font-size-36--sm">Chúng tôi cam kết</h2>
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
                
                
            </div>
        <!--========== END PAGE CONTENT ==========-->

         <a href="https://zalo.me/<?= $phones[0]; ?>" target="_blank" class="contact-button contact-zalo">
            <img title="Zalo" width="40" src="<?= option('upload_folder'); ?>socials/Zalo.png">
        </a>
        <a href="tel:<?= $phones[0]; ?>" target="_blank" class="contact-button contact-phone">
            <img title="Hotline" width="40" src="<?= option('upload_folder'); ?>socials/Phone.png">
        </a>
        <!--========== FOOTER ==========-->
        <footer class="g-bg-color--dark">
            <!-- Links -->
            <div class="g-hor-divider__dashed--white-opacity-lightest">
                <div class="container g-padding-y-80--xs">
                    <div class="row">
                        <div class="col-lg-2 g-margin-b-20--xs g-margin-b-0--md">
                            <ul class="list-unstyled g-ul-li-tb-5--xs g-margin-b-0--xs">
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url(); ?>">Trang chủ</a></li>
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url('about'); ?>">Giới thiệu</a></li>
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url('contact'); ?>">Liên hệ</a></li>
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url('booking'); ?>">Đặt lịch</a></li>
                            </ul>
                        </div>
                         <div class="col-lg-2 g-margin-b-40--xs g-margin-b-0--md">
                            <ul class="list-unstyled g-ul-li-tb-5--xs g-margin-b-0--xs">
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url('blog'); ?>">Tin tức</a></li>
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url('course'); ?>">Khóa học</a></li>
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= user_url('teacher'); ?>">Giảng viên</a></li>
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= user_url('account'); ?>">Tài khoản</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-2 g-margin-b-40--xs g-margin-b-0--md">
                            <ul class="list-unstyled g-ul-li-tb-5--xs g-margin-b-0--xs">
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url('policies'); ?>">Chính sách</a></li>
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url('terms'); ?>">Điều khoản</a></li>
                                <li><a class="g-font-size-15--xs active" href="<?= base_url('service'); ?>">Dịch vụ</a></li>
                                <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= base_url('questions'); ?>">Hỏi đáp - FAQs</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-2 g-margin-b-20--xs g-margin-b-0--md">
                            <ul class="list-unstyled g-ul-li-tb-5--xs g-margin-b-0--xs">
                                <?php foreach($socials as $social): ?>
                                    <?php if($social['link'] != null): ?>
                                       <li><a class="g-font-size-15--xs g-color--white-opacity" href="<?= $social['link']; ?>"><?= $social['name']; ?></a></li>
                                    <?php endif; ?>
                                <?php endforeach;?>
                            </ul>
                        </div>
                        <div class="col-lg-4 g-margin-b-40--xs g-margin-b-0--md">
                            <h3 class="g-font-size-18--xs g-color--white"><?= $settings['name']; ?></h3>
                            <p class="g-color--white-opacity"><?= $settings['about']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Links -->

            <!-- Copyright -->
            <div class="container g-padding-y-50--xs">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-xs-12">
                        <a href="<?= base_url(); ?>">
                            <img class="g-width-100--xs g-height-auto--xs" src="<?= option('upload_folder'); ?>settings/<?= $settings['logo']; ?>" alt="Logo">
                        </a>
                    </div>
                    
                    <div class="col-lg-4 col-md-4 col-xs-12 g-text-left--xs">
                        <p class="g-font-size-14--xs g-margin-b-0--xs g-color--white-opacity-light"><a href="<?= base_url(); ?>"><?= $settings['name']; ?></a> made by: <a href="http://www.hoangvupcx.com/">hoangvupcx.com</a></p>
                    </div>
 
                 
                    <div class="col-lg-4 col-md-4 col-xs-12 g-text-left--xs">
                        <p class="g-font-size-14--xs g-margin-b-0--xs g-color--white-opacity-light"><?= $settings['copyright']; ?></p>  

                    </div>
                </div>
            </div>
            <!-- End Copyright -->
        </footer>
        <!--========== END FOOTER ==========-->

        <!-- Back To Top -->
        <a href="javascript:void(0);" class="s-back-to-top js__back-to-top"></a>

        <!--========== JAVASCRIPTS (Load javascripts at bottom, this will reduce page load time) ==========-->
        <?= \System\Libraries\Render::renderAsset('footer', 'frontend') ?>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsXUGTFS09pLVdsYEE9YrO2y4IAncAO2U"></script>

    </body>
</html>

