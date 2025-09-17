<?php
    namespace System\Libraries;
?>
<!DOCTYPE html>
 <?php
    $name = $settings['name'];
    $url = public_url();
    $logo = public_url(option('upload_folder') . 'settings/' . $settings['logo']);
    $description = $settings['about'];
    
    $address = $settings['address'];
    $parts = explode(',', $address);
    
    $phone = preg_replace('/^0/', '+84', $phones[0]);

?>
<html lang="en">
<head>
    <title>Trang chủ | <?= $name; ?></title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <meta name="description" content="<?= strip_tags($description); ?>" />
    <meta name="keywords" content="khóa học chứng khoán, học đầu tư, <?= $name; ?>, học phân tích kỹ thuật, đầu tư tài chính" />
    <meta property="og:title" content="Trang chủ | <?= $name ?>">
    <meta property="og:description" content="<?= strip_tags($description); ?>">
    <meta property="og:url" content="<?= $url; ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= $logo; ?>">
    <link rel="canonical" href="<?= $url; ?>" />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "EducationalOrganization",
      "name": "<?= $name;?>",
      "url": "<?= $url; ?>",
      "logo": "<?= $logo; ?>",
      "description": "<?= $description; ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?= $parts[0]; ?>",
        "addressLocality": "<?= $parts[2]; ?>",
        "addressRegion": "<?= $parts[3]; ?>h",
        "postalCode": "700000",
        "addressCountry": "VN"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?= $phone;?>",
        "contactType": "customer support",
        "areaServed": "VN",
        "availableLanguage": ["Vietnamese"]
      },
      "sameAs": [
        "<?= $settings['facebook'];?>",
        "<?= $settings['instagram'];?>"
        "<?= $settings['fanpage'];?>"
      ]
    }
    </script>
    <style>
        p {
            padding-bottom: 10px !important;
        }
    </style>

</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'default',
                'active' => 'home',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== SWIPER SLIDER ==========-->
        <div class="s-swiper js__swiper-one-item">
            <!-- Swiper Wrapper -->
            <div class="swiper-wrapper">
                <div class="g-fullheight--xs g-bg-position--center swiper-slide" style="background: url('<?= option('upload_folder'); ?>1920x1080/02.jpg');">
                    <div class="container g-text-center--xs g-ver-center--xs">
                        <div class="g-margin-b-30--xs">
                            <h1 class="g-font-size-35--xs g-font-size-45--sm g-font-size-55--md g-color--white">Nâng tầm kiến thức<br>Vững bước đầu tư</h1>
                        </div>
                    </div>
                </div>
                <div class="g-fullheight--xs g-bg-position--center swiper-slide" style="background: url('<?= option('upload_folder'); ?>1920x1080/01.jpg');">
                    <div class="container g-text-center--xs g-ver-center--xs">
                        <div class="g-margin-b-30--xs">
                            <div class="g-margin-b-30--xs">
                                <h2 class="g-font-size-35--xs g-font-size-45--sm g-font-size-55--md g-color--white">Đào tạo chuyên gia tài chính<br>Bắt đầu ngay hôm nay</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Swiper Wrapper -->

            <!-- Arrows -->
            <a href="javascript:void(0);" class="s-swiper__arrow-v1--right s-icon s-icon--md s-icon--white-brd g-radius--circle ti-angle-right js__swiper-btn--next"></a>
            <a href="javascript:void(0);" class="s-swiper__arrow-v1--left s-icon s-icon--md s-icon--white-brd g-radius--circle ti-angle-left js__swiper-btn--prev"></a>
            <!-- End Arrows -->
            
            <a href="#js__scroll-to-section" class="s-scroll-to-section-v1--bc g-margin-b-15--xs">
                <span class="g-font-size-18--xs g-color--white ti-angle-double-down"></span>
                <p class="text-uppercase g-color--white g-letter-spacing--3 g-margin-b-0--xs">Khám phá</p>
            </a>
        </div>
        <!--========== END SWIPER SLIDER ==========-->

        <!--========== PAGE CONTENT ==========-->
        <!-- Features -->
        <div id="js__scroll-to-section" class="container g-padding-y-80--xs g-padding-y-80--sm">
            <div class="g-text-center--xs g-margin-b-100--xs">
                <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $settings['name']; ?></p>
                <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair"><?= $settings['slogan']; ?></h2>
            </div>
            <div class="row g-margin-b-60--xs g-margin-b-70--md">
                <?php foreach($services as $service): ?>
                    <div class="col-sm-6 col-md-4 g-margin-b-40--md g-margin-b-20--xs g-margin-b-0--md">
                        <div class="clearfix">
                            <div class="g-media g-width-30--xs">
                                <div class="wow fadeInDown" data-wow-duration=".3" data-wow-delay=".1s">
                                    <i class="g-font-size-28--xs g-color--primary <?= $service['icon']?>"></i>
                                </div>
                            </div>
                            <div class="g-media__body g-padding-x-20--xs">
                                <h3 class="g-font-size-18--xs"><?= $service['name']?></h3>
                                <p class="g-margin-b-0--xs"><?= $service['content']?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
            </div>
            <!-- // end row  -->
        </div>
        <!-- End Features -->

        <!-- Parallax -->
        <!--<div class="bg-fix" style="background: url(<?= option('upload_folder'); ?>1920x1080/03.jpg) 50% 0 no-repeat fixed;">-->
        <!--    <div class="container g-text-center--xs g-padding-y-80--xs g-padding-y-125--sm">-->
        <!--        <div class="g-margin-b-80--xs">-->
        <!--            <h2 class="g-font-size-40--xs g-font-size-50--sm g-font-size-60--md g-color--white">Chiến lược bắt đầu từ góc nhìn</h2>-->
        <!--        </div>-->
        <!--        <a href="<?= base_url('course')?>" class="text-uppercase s-btn s-btn--md s-btn--white-brd g-radius--50">Tìm hiểu</a>-->
        <!--    </div>-->
        <!--</div>-->
        
        <div class="s-promo-block-v3 g-bg-position--center g-fullheight--sm" style="background: url('<?= option('upload_folder'); ?>1920x1080/09.jpg'); position: relative">
            <div class="container g-ver-center--sm g-padding-y-125--xs g-padding-y-0--sm">
                <div class="g-margin-t-30--xs g-margin-t-0--sm g-margin-b-30--xs g-margin-b-70--md">
                    <h1 class="g-font-size-35--xs g-font-size-45--sm g-font-size-50--lg g-color--white"><?= $settings['name']; ?></h1>
                </div>
                <div class="row">
                    <div class="col-sm-8 col-sm-push-4 g-margin-b-50--xs g-margin-b-0--md">
                        <div class="s-promo-block-v3__divider g-display-none--xs g-display-block--md"></div>
                        <div class="row">
                            <div class="col-sm-6 g-margin-b-30--xs g-margin-b-0--md">
                                <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".4s" style="visibility: visible; animation-delay: 0.4s; animation-name: fadeInLeft;">
                                    <p class="g-font-size-18--xs g-color--white-opacity"><?= $settings['about']; ?></p>
                                </div>
                            </div>
                            <div class="col-sm-5 col-sm-offset-1">
                                <div class="clearfix">
                                    <div class="pull-left">
                                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInLeft;">
                                            <span class="s-promo-block-v3__date g-font-size-100--xs g-font-size-135--lg g-font-weight--300 g-color--primary">05</span>
                                        </div>
                                    </div>
                                    <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInLeft;">
                                        <span class="s-promo-block-v3__month g-font-size-18--xs g-font-size-22--lg g-font-weight--300 g-color--white-opacity-light">Tháng 5</span>
                                        <span class="s-promo-block-v3__year g-font-size-18--xs g-font-size-22--lg g-font-weight--300 g-color--white-opacity-light">2025</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-sm-pull-8">
                        <div class="wow fadeInLeft animated" data-wow-duration=".3" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInLeft;">
                            <a class="js__popup__youtube" href="https://www.youtube.com/watch?v=lcFYdgZKZxY" title="Intro Video">
                                <i class="s-icon s-icon--lg s-icon--white-bg g-radius--circle ti-control-play"></i>
                                <span class="text-uppercase g-font-size-13--xs g-color--white g-padding-x-15--xs">Xem video</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Parallax -->

        <!-- Culture -->
        <div class="g-promo-section">
            <div class="container g-padding-y-80--xs g-padding-y-125--sm">
                <div class="row">
                    <div class="col-sm-6 col-md-3 g-margin-t-15--xs g-margin-b-60--xs g-margin-b-0--lg">
                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs">Giới thiệu</p>
                        <div class="wow fadeInLeft" data-wow-duration=".3" data-wow-delay=".1s">
                            <h2 class="g-font-size-40--xs g-font-size-50--sm g-font-size-60--md g-font-family--playfair">A.F.T</h2>
                        </div>
                        <div class="wow fadeInLeft" data-wow-duration=".3" data-wow-delay=".3s">
                            <h2 class="g-font-size-40--xs g-font-size-50--sm g-font-size-60--md g-font-family--playfair">Education</h2>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-5 col-md-offset-1">
                        <p class="g-font-size-18--xs"><?= nl2br($settings['description']); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-3 g-promo-section__img-right--lg g-bg-position--center g-height-100-percent--md js__fullwidth-img">
                <img class="img-responsive" src="<?= option('upload_folder'); ?>970x970/03.jpg" alt="Image" loading="lazy">
            </div>
        </div>
        <!-- End Culture -->

        <!-- Subscribe -->
        <div class="bg-fix" style="background: url(<?= option('upload_folder'); ?>1920x1080/07.jpg) 50% 0 no-repeat fixed;">
            <div class="g-container--sm g-text-center--xs g-padding-y-80--xs g-padding-y-125--sm">
                <div class="g-margin-b-80--xs">
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--white-opacity g-letter-spacing--2 g-margin-b-25--xs">Đăng ký</p>
                    <h2 class="g-font-size-32--xs g-font-size-36--md g-color--white">Đã có hơn <?= $settings['number_student']?> người tham gia</h2>
                </div>
                <div class="row">
                    <div class="col-sm-6 col-sm-offset-3 col-xs-10 col-xs-offset-1">
                         <a href="<?= base_url('course')?>" class="text-uppercase s-btn s-btn--md s-btn--white-brd g-radius--50">Đăng ký ngay</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Subscribe -->

        <!-- Portfolio Filter -->
        <div class="container g-padding-y-80--xs">
            <div class="g-text-center--xs">
                <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Các khóa đào tạo</h2>
            </div>
        </div>
        <!-- End Portfolio Filter -->

        <!-- Portfolio Gallery -->
       <div class="container mb-5 g-padding-b-80--xs g-padding-b-125--sm">
            <div class="row g-overflow--hidden m-0">
                <?php foreach($courses as $course): ?>
                    <div class="col-md-3 col-sm-6 col-xs-12 g-margin-b-30--xs">
                        <a href="<?= base_url('course/detail/' . $course['slug']); ?>">
                            <!-- News -->
                            <article>
                                <div class="aspect-ratio aspect-4-3">
                                    <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>course/<?= $course['picture']; ?>" alt="<?= $course['name']; ?>" title="<?= $course['name']; ?>">
                                </div>
                                <div class="g-bg-color--white g-box-shadow__dark-lightest-v2 g-padding-x-20--xs g-padding-y-20--xs">
                                    <p class="g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--1"><?= number_format($course['price'] - $course['price'] * $course['discount'] / 100); ?>đ</p>
                                    <h3 class="g-font-size-18--xs g-letter-spacing--1" title="<?= $course['name']; ?>"><a href="<?= base_url('course/detail/' . $course['slug']); ?>" class="text-truncate-2-lines"><?= $course['name']; ?></a></h3>
                                    <div class="text-truncate-2-lines"><?= $course['description']; ?></div>
                                </div>
                            </article>
                            <!-- End News -->
                        </a>
                    </div>
                <?php endforeach;?>
                 <div class="col-md-12 g-margin-b-30--xs g-margin-b-0--md g-text-center--xs">
                      <a href="<?= base_url('course')?>" class="text-uppercase s-btn s-btn--md s-btn--dark-brd g-radius--50">Xem thêm</a>
                 </div>
            </div>
        </div>
        <!-- End Portfolio -->

        
        <!-- Testimonials -->
        <?php if(!empty($reviews)): ?>
        <div class="js__parallax-window bg-fix" style="background: url(<?= option('upload_folder'); ?>1920x1080/04.jpg) 100% 0 no-repeat fixed;">
            <div class="container g-text-center--xs g-padding-y-80--xs g-padding-y-125--sm">
                <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--white-opacity g-letter-spacing--2 g-margin-b-50--xs">Đánh giá và nhận xét</p>
                <img class="g-width-70--xs g-margin-b-30--xs" src="<?= option('upload_folder'); ?>settings/<?= $settings['logo']; ?>" alt="Image" loading="lazy">
                <div class="s-swiper js__swiper-testimonials swiper-container-horizontal">
                    <!-- Swiper Wrapper -->
                    <div class="swiper-wrapper g-margin-b-50--xs">
                        <?php foreach($reviews as $review): ?>
                        <div class="swiper-slide g-padding-x-130--sm g-padding-x-150--lg">
                            <div class="g-padding-x-20--xs g-padding-x-50--lg">
                                <div class="g-margin-b-40--xs">
                                    <p class="g-font-size-22--xs g-font-size-28--sm g-color--white"><i>"<?= $review['content']; ?>"</i></p>
                                </div>
                                <div class="center-block g-hor-divider__solid--white-opacity-lightest g-width-100--xs g-margin-b-30--xs"></div>
                                <h4 class="g-font-size-15--xs g-font-size-18--sm g-color--white-opacity-light g-margin-b-5--xs"><?= $review['type'] == 'parents' ? 'Phụ huynh' : 'Học viên'; ?></h4>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- End Swipper Wrapper -->

                    <!-- Arrows -->
                    <div class="g-font-size-22--xs g-color--white-opacity js__swiper-fraction swiper-pagination-fraction"><span class="swiper-pagination-current">1</span> / <span class="swiper-pagination-total">3</span></div>
                    <a href="javascript:void(0);" class="g-display-none--xs g-display-inline-block--sm s-swiper__arrow-v1--right s-icon s-icon--md s-icon--white-brd g-radius--circle ti-angle-right js__swiper-btn--next"></a>
                    <a href="javascript:void(0);" class="g-display-none--xs g-display-inline-block--sm s-swiper__arrow-v1--left s-icon s-icon--md s-icon--white-brd g-radius--circle ti-angle-left js__swiper-btn--prev"></a>
                    <!-- End Arrows -->
                </div>
            </div>
        </div>
        <?php endif; ?>
     

        <!-- News -->
        <div class="container g-padding-y-80--xs g-padding-y-125--sm">
            <div class="g-text-center--xs g-margin-b-80--xs">
                <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs">Tin tức</p>
                <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Mới nhất</h2>
            </div>
            <div class="row">
                <?php foreach($blogs as $blog): ?>
                    <div class="col-md-3 col-sm-6 col-xs-12 g-margin-b-30--xs">
                        <?php
                            if($blog['link'] == null){
                                $link = base_url('blog/detail/' . $blog['slug']);
                            } else {
                                $link = $blog['link'];
                            }
                        ?>
                        <a href="<?= $link ?>">
                            <!-- News -->
                            <article>
                                <div class="aspect-ratio aspect-4-3">
                                    <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>blog/<?= $blog['picture']; ?>" alt="<?= $blog['name']; ?>" title="<?= $blog['name']; ?>">
                                </div>
                                <div class="g-bg-color--white g-box-shadow__dark-lightest-v2 g-padding-x-20--xs g-padding-y-20--xs">
                                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2"><?= $blog['term_name']; ?></p>
                                    <h3 class="g-font-size-18--xs g-letter-spacing--1" title="<?= $blog['name']; ?>"><a href="<?= $link; ?>" class="text-truncate-2-lines"><?= $blog['name']; ?></a></h3>
                                    <div class="text-truncate-2-lines"><?= $blog['description']; ?></div>
                                </div>
                            </article>
                            <!-- End News -->
                        </a>
                    </div>
                <?php endforeach;?>
                 <div class="col-md-12 g-margin-b-30--xs g-margin-b-0--md g-text-center--xs">
                      <a href="<?= base_url('blog')?>" class="text-uppercase s-btn s-btn--md s-btn--dark-brd g-radius--50">Xem thêm</a>
                 </div>
            </div>
            
        </div>
        <!-- End News -->

        <!-- Counter -->
        <div class="bg-fix" style="background: url(<?= option('upload_folder'); ?>1920x1080/06.jpg) 100% 0 no-repeat fixed;">
            <div class="container g-padding-y-80--xs g-padding-y-125--sm">
                <div class="row">
                    <div class="col-md-3 col-xs-6 g-full-width--xs g-margin-b-70--xs g-margin-b-0--lg">
                        <div class="g-text-center--xs">
                            <div class="g-margin-b-10--xs">
                                <figure class="g-display-inline-block--xs g-font-size-70--xs g-color--white js__counter"><?= (int)$settings['start_year'] ; ?></figure>
                            </div>
                            <div class="center-block g-hor-divider__solid--white g-width-40--xs g-margin-b-25--xs"></div>
                            <h4 class="g-font-size-18--xs g-color--white">Hoạt động từ</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-xs-6 g-full-width--xs g-margin-b-70--xs g-margin-b-0--lg">
                        <div class="g-text-center--xs">
                            <div class="g-margin-b-10--xs">
                                <figure class="g-display-inline-block--xs g-font-size-70--xs g-color--white js__counter"><?= (int)$settings['number_student']?></figure>
                                <span class="g-font-size-40--xs g-color--white">+</span>
                            </div>
                            <div class="center-block g-hor-divider__solid--white g-width-40--xs g-margin-b-25--xs"></div>
                            <h4 class="g-font-size-18--xs g-color--white">Học viên</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-xs-6 g-full-width--xs g-margin-b-70--xs g-margin-b-0--sm">
                        <div class="g-text-center--xs">
                            <figure class="g-display-block--xs g-font-size-70--xs g-color--white g-margin-b-10--xs js__counter"><?= count($coursesTotal); ?></figure>
                            <div class="center-block g-hor-divider__solid--white g-width-40--xs g-margin-b-25--xs"></div>
                            <h4 class="g-font-size-18--xs g-color--white">Khóa học</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-xs-6 g-full-width--xs">
                        <div class="g-text-center--xs">
                            <div class="g-margin-b-10--xs">
                                <figure class="g-display-inline-block--xs g-font-size-70--xs g-color--white js__counter"><?= (int)$settings['number_reward']?></figure>
                                <span class="g-font-size-40--xs g-color--white">+</span>
                            </div>
                            <div class="center-block g-hor-divider__solid--white g-width-40--xs g-margin-b-25--xs"></div>
                            <h4 class="g-font-size-18--xs g-color--white">Giải thưởng</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Counter -->

        <!-- Feedback Form -->
        <div class="g-bg-color--sky-light">
            <div class="container g-padding-y-80--xs g-padding-y-125--sm">
                <div class="g-text-center--xs g-margin-b-80--xs">
                    <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Tư vấn khóa học</h2>
                    <a href="<?= base_url('booking')?>" class="text-uppercase s-btn s-btn--md s-btn--primary-brd g-radius--50">Đặt lịch ngay</a>
                </div>
               
            </div>
        </div>
        <div class="g-bg-color--sky-light">
            <div class="container g-padding-y-80--xs g-padding-y-125--sm">
                <div class="g-text-center--xs g-margin-b-80--xs">
                    <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Hình ảnh lớp học</h2>
                </div>
                <div class="g-text-center--xs g-margin-b-40--xs">
                    <div class="swiper swiper-marqueeLoop overflow-hidden">
                      <div class="swiper-wrapper">
                        <div class="swiper-slide shrink-0">
                          <img src="https://picsum.photos/id/1/465/300" class="swiper-slide-custom" />
                        </div>
                        <div class="swiper-slide shrink-0">
                          <img src="https://picsum.photos/id/2/465/300" class="swiper-slide-custom" />
                        </div>
                        <div class="swiper-slide shrink-0">
                          <img src="https://picsum.photos/id/3/465/300" class="swiper-slide-custom" />
                        </div>
                        <div class="swiper-slide shrink-0">
                          <img src="https://picsum.photos/id/4/465/300" class="swiper-slide-custom" />
                        </div>
                        <!-- Duplicate -->
                        <div class="swiper-slide shrink-0">
                          <img src="https://picsum.photos/id/1/465/300" class="swiper-slide-custom" />
                        </div>
                        <div class="swiper-slide shrink-0">
                          <img src="https://picsum.photos/id/2/465/300" class="swiper-slide-custom" />
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="s-promo-block-v2" style="background: url(<?= option('upload_folder'); ?>1920x1080/03.jpg) 50% 31px / cover no-repeat fixed;">
            <div class="container g-padding-y-80--xs g-padding-y-125--sm">
                <div class="row g-hor-centered-row--md">
                    <div class="col-md-7 g-hor-centered-row__col g-padding-y-80--xs">
                        <h2 class="g-font-size-40--xs g-font-size-50--sm g-font-size-60--md g-color--white g-font-family--playfair">Gửi đánh giá</h2>
                        <div class="g-margin-b-20--xs">
                            <span class="g-font-size-30--xs g-color--white">Mọi đánh giá của bạn sẽ được <?= $name; ?> ghi nhận.</span>
                        </div>
                        <p class="g-font-size-18--xs g-color--white-opacity g-margin-b-40--xs"> Chúng tôi rất trân trọng ý kiến của bạn! Hãy chia sẻ đánh giá của bạn về dịch vụ của chúng tôi để giúp chúng tôi ngày càng hoàn thiện hơn và phục vụ bạn tốt hơn trong tương lai! </p>
                    </div>
                    <div class="col-md-5 g-hor-centered-row__col g-margin-b-80--xs">
                        <form method="POST" action="#" id="reviewForm" class="center-block s-promo-block-v2__form g-width-100-percent--xs g-width-400--sm g-bg-color--dark-light g-padding-x-50--xs g-padding-y-80--xs g-radius--4">
                            <div class="g-text-center--xs g-margin-b-40--xs">
                                <h2 class="g-font-size-30--xs g-color--white">Đánh giá</h2>
                            </div>
                            <div class="loader-backdrop" id="loading" style="display: none;">
                                <div class="loader"></div>
                            </div>
                            
                            <div class="g-margin-b-40--xs">
                                <select name="type" class="form-control s-form-v3__input s-form-select" id="type" name="type">
                                    <option value="default">Bạn là? (*)</option>
                                    <option value="parents">Phụ huynh</option>
                                    <option value="student">Học viên</option>
                                </select>
                                <div class="error-message" style="color: red; display: none;">Vui lòng chọn thông tin này.</div>
                            </div>
                            <div class="g-margin-b-40--xs">
                                <input type="text" class="form-control s-form-v3__input" id="name" name="name" placeholder="Họ tên (*)">
                                <div class="error-message" style="color: red; display: none;">Vui lòng nhập họ tên.</div>
                            </div>
                            <div class="g-margin-b-40--xs">
                                <input type="number" class="form-control s-form-v3__input" id="phone" name="phone" placeholder="Số điện thoại (*)">
                                <div class="error-message" style="color: red; display: none;">Vui lòng nhập số điện thoại.</div>
                            </div>
                            <div class="g-margin-b-40--xs">
                                <textarea class="form-control s-form-v3__input" id="review" name="review" placeholder="Đánh giá (*)"></textarea>
                                <div class="error-message" style="color: red; display: none;">Vui lòng nhập đánh giá.</div>
                            </div>
                            <div class="g-text-center--xs">
                                <input type="hidden" id="csrf_token" name="csrf_token" value="<?= Session::csrf_token(600); ?>">
                                <button type="submit" id="submit" class="text-uppercase btn-block s-btn s-btn--md g-radius--50 g-padding-x-50--xs g-margin-b-20--xs">Gửi</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
<?php
    Render::block('footer', [
        'layout' => 'default',
        'active' => 'home',
        'settings' => $settings,
        'socials' => $socials,
        'phones' => $phones
        ]);
?>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.js"></script>
<script>
    // Swiper di chuyển từ trái sang phải
// Swiper di chuyển từ trái sang phải (mặc định)
new Swiper(".swiper-marqueeLoop", {
  slidesPerView: 4, // mặc định desktop
  spaceBetween: 24,
  loop: true,
  speed: 4000,
  autoplay: {
    delay: 0,
    disableOnInteraction: false,
  },

  // Cấu hình chiều ngang
  direction: 'horizontal',  // Đảm bảo di chuyển theo chiều ngang
  
  // 🔥 Responsive breakpoints
  breakpoints: {
    320: {
      slidesPerView: 1.5, // mobile nhỏ
      spaceBetween: 12,
    },
    480: {
      slidesPerView: 2,
      spaceBetween: 16,
    },
    640: {
      slidesPerView: 3,
      spaceBetween: 20,
    },
    1024: {
      slidesPerView: 4,
      spaceBetween: 24,
    },
  },
});


</script>
<script>
    $(document).ready(function () {
        // Hàm kiểm tra validate form
        $('#reviewForm').on('submit', function (e) {
            e.preventDefault(); // Ngừng submit form để kiểm tra trước

            let isValid = true;

            // Kiểm tra select
            if ($('#type').val() === 'default') {
                $('#type').next('.error-message').show();
                isValid = false;
            } else {
                $('#type').next('.error-message').hide();
            }

            // Kiểm tra tên
            if ($('#name').val().trim() === '') {
                $('#name').next('.error-message').show();
                isValid = false;
            } else {
                $('#name').next('.error-message').hide();
            }

            // Kiểm tra số điện thoại
            if ($('#phone').val().trim() === '') {
                $('#phone').next('.error-message').show();
                isValid = false;
            } else {
                $('#phone').next('.error-message').hide();
            }

            // Kiểm tra đánh giá
            if ($('#review').val().trim() === '') {
                $('#review').next('.error-message').show();
                isValid = false;
            } else {
                $('#review').next('.error-message').hide();
            }

            // Nếu form hợp lệ, thực hiện gửi AJAX
            if (isValid) {
                // Hiển thị spinner khi đang gửi dữ liệu
                $('#loading').show();

                var formData = {
                    'type': $('#type').val(),
                    'name': $('#name').val(),
                    'phone': $('#phone').val(),
                    'review': $('#review').val(),
                };

                $.ajax({
                    type: 'POST',
                    url: '<?= base_url('review'); ?>', // URL xử lý form (PHP)
                    data: formData,
                    dataType: 'json',
                    success: function (response) {
                        $('#loading').hide(); // Ẩn spinner khi nhận được phản hồi
                        if (response.status === 'success') {
                            // Sử dụng SweetAlert để hiển thị thông báo thành công
                            Swal.fire({
                                title: 'Thành công!',
                                text: 'Đánh giá của bạn đã được gửi thành công!',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            });

                            $('#reviewForm')[0].reset(); // Reset form
                        } else {
                            // Sử dụng SweetAlert để hiển thị thông báo lỗi
                            Swal.fire({
                                title: 'Lỗi!',
                                text: 'Có lỗi xảy ra. Vui lòng thử lại!',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function () {
                        $('#loading').hide();
                        Swal.fire({
                            title: 'Lỗi!',
                            text: 'Có lỗi xảy ra khi gửi dữ liệu.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });

        // Xử lý khi người dùng nhập liệu vào các trường
        $('#type, #name, #phone, #review').on('input change', function () {
            if ($(this).val().trim() !== '' && $(this).val() !== 'default') {
                $(this).next('.error-message').hide();
            }
        });
    });
</script>
    </body>
</html>

