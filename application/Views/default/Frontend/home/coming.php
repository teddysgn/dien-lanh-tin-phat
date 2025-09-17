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
                            <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider" href="<?= base_url('service')?>">Dịch vụ</a></li>
                            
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
          <div class="g-bg-position--center g-fullheight--xs" style="background: url('img/1920x1080/08.jpg');">
            <div class="container js__ver-center-aligned">
                <div class="g-text-center--xs">
                    <div class="g-margin-t-40--xs g-margin-b-60--xs g-margin-b-80--sm">
                        <h1 class="g-font-size-32--xs g-font-size-50--sm g-font-size-60--md g-margin-b-30--xs g-font-family--playfair">Nội dung đang cập nhật</h1>
                        <p class="text-uppercase g-font-size-20--md g-font-weight--300"><?= $settings['name']; ?> sẽ sớm cập nhật tính năng này</p>
                    </div>
                    <a href="<?= base_url('contact'); ?>" class="text-uppercase s-btn s-btn--md s-btn--dark-brd g-radius--50 g-padding-x-50--xs g-margin-b-20--xs">Liên hệ</a>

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

        <!-- Back To Top -->
        <a href="javascript:void(0);" class="s-back-to-top js__back-to-top"></a>

        <!--========== JAVASCRIPTS (Load javascripts at bottom, this will reduce page load time) ==========-->
        <?= \System\Libraries\Render::renderAsset('footer', 'frontend') ?>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsXUGTFS09pLVdsYEE9YrO2y4IAncAO2U"></script>

    </body>
</html>

