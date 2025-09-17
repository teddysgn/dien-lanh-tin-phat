<?php
    namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $item['name']; ?> | <?= $settings['name']; ?></title>
   
    <meta name="description" content="<?= strip_tags($item['description']);?>" />
    <meta name="keywords" content="khóa học chứng khoán, học đầu tư, <?= $name; ?>, học phân tích kỹ thuật, đầu tư tài chính" />
    <meta property="og:title" content="<?= $item['name']; ?> | <?= $settings['name']; ?>">
    <meta property="og:description" content="<?= strip_tags($item['description']);?>">
    <meta property="og:url" content="<?= base_url('course/detail/' . $item['slug']); ?>">
    <meta property="og:type" content="article">
    <meta property="og:image" content="<?= public_url(option('upload_folder') . 'blog/' . $item['picture']); ?>">
    <link rel="canonical" href="<?= base_url('course/detail/' . $item['slug']); ?>" />

    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <style>
        #mCSB_1_container {
            height: 100%;
        }
        .content-html ul, .content-html li {
            list-style: disc;
            margin-left: 1rem;
            padding-left: 1rem;
            color: #656565;
          }
    </style>
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
 
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Course",
      "name": "<?= $item['name']; ?>",
      "description": "<?= strip_tags($item['description']); ?>",
      "provider": {
        "@type": "EducationalOrganization",
        "name": "<?= $settings['name']; ?>",
        "sameAs": "<?= public_url(); ?>"
      }
    }
    
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Trang chủ",
          "item": "<?= base_url(); ?>"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "<?= $item['category_name']; ?>",
          "item": "<?= base_url('course'); ?>"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "<?= $item['name']; ?>",
          "item": "<?= base_url('course/detail/' . $item['slug']); ?>"
        }
      ]
    }
    </script>
</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'layout_1',
                'active' => 'course',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== SWIPER SLIDER ==========-->

        <div class="container g-padding-y-80--xs g-padding-y-125--sm">
            <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                <div class="col-md-6 g-hor-centered-row__col" style="vertical-align: top">
                    <div class="col-md-12 g-margin-b-60--md mb-4 md:pr-16">
                        <div class="wow fadeInLeft" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible;">
                            <img class="img-responsive w-full" src="<?= option('upload_folder'); ?>course/<?= $item['picture']; ?>" alt="<?= $item['name']; ?>">
                        </div>
                    </div>
                    <div class="row col-md-12">
                        <ul class="list-unstyled col-xs-6 g-ul-li-tb-5--xs">
                            <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-eye"></i><?= $item['view']; ?> Lượt xem</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 g-hor-centered-row__col" style="vertical-align: top">
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2"><?= $item['category_name']; ?></p>
                    <h1 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs g-font-family--playfair"><?= $item['name']; ?></h1>
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0">Thông tin</p>
                    <p class="mb-0">
                        <span class="g-font-weight--700 g-color--dark">Chi phí: </span>
                        <span class="g-font-weight--700 g-color--primary"><?= number_format($item['price'] - $item['price'] * $item['discount'] / 100); ?>đ</span>
                    </p>
                    <p class="g-font-weight--700"><a href="#" class="scroll-to g-color--dark" data-target="#schedule">Lịch học</a></p>

                    
                    
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0 mt-4">Đối tượng phù hợp</p>
                    <p class="mb-0"><?= $item['category_suitable']; ?></p>
                    <p class="content-html"><?= nl2br($item['category_description']); ?></p>
                    <p class="content-html g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0 mt-4">Chi tiết khóa học</p>
                        <div class="content-html"><?= nl2br($item['description']); ?></div>
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing-- mb-0 mt-4">Kết quả sau khi học</p>
                    <p class="content-html"> <?= nl2br($item['result']); ?></p>
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0 mt-4">Giáo trình</p>
                    <a href="<?= base_url('booking'); ?>" class="s-btn s-btn--sm s-btn--primary-bg g-padding-x-40--xs g-margin-b-20--xs"  id="schedule">Đặt lịch tư vấn</a>
                    <a href="tel:<?= preg_replace('/^0/', '+84', $phones[0]); ?>" class="s-btn s-btn--sm s-btn--white-bg g-padding-x-40--xs g-margin-b-20--xs" >Liên hệ hotline</a>

                    
                </div>
            </div>
            
            <?php  $schedules = json_decode($item['schedule'], true); ?>
            <?php if(!empty($schedules)): ?>
                <div class="g-text-center--xs g-margin-b-40--xs">
                    <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Lịch học</h2>
                </div>
                
                <div class="row g-row-col--0 g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                    <?php
                        $dayMap = [
                            "2" => "2",
                            "3" => "3",
                            "4" => "4",
                            "5" => "5",
                            "6" => "6",
                            "7" => "7",
                            "8" => "CN"
                        ];
                        $count = 1;
                       
                        $current_date = date('Y-m-d');

                        // Lọc dữ liệu để loại bỏ các phần tử có start_date nhỏ hơn ngày hiện tại
                        $filtered_data = array_filter($schedules, function($item) use ($current_date) {
                            return $item['start_date'] >= $current_date;
                        });
                        
                        // Đặt lại chỉ số mảng sau khi lọc
                        $schedules = array_values($filtered_data);
                    ?>
                    
                    <?php if(!empty($schedules)): ?>
                    
                        <?php foreach($schedules as $schedule): ?>
                            <?php
                                $mappedDays     = array_map(fn($d) => $dayMap[$d] ?? $d, $schedule['days']);
                                $dayStr         = "Thứ " . implode(' - ', $mappedDays);
                                $class          = $count % 2 == 0 ? 'g-bg-color--sky-light' : '';
                                $count++;
                            ?>
                            <div class="col-sm-3">
                                <div class="g-text-center--xs g-padding-x-30--xs g-padding-x-50--lg g-padding-y-70--xs <?= $class; ?>">
                                    
                                    <h2 class="g-font-size-26--xs g-font-family--playfair">Khai giảng</h2>
                                    <h2 class="g-font-size-26--xs g-color--primary"><?= date("d/m/Y", strtotime($schedule['start_date']));?></h2>
                                    <ul class="list-unstyled g-ul-li-tb-3--xs">
                                        <li><?= $schedule['start_time']; ?> - <?= $schedule['end_time']; ?></li>
                                        <li><?= $dayStr; ?></li>
                                        <li><?= $schedule['total_date']; ?> buổi</li>
                                        <li><?= ucfirst($schedule['type']); ?></li>
                                        <hr>
                                        <li>Dự kiến kết thúc: <?= date("d/m/Y", strtotime($schedule['end_date']));?></li>
                                        <a href="<?= base_url('booking'); ?>" class="s-btn s-btn--sm s-btn--white-bg g-padding-x-40--xs g-margin-b-20--xs"  id="schedule">Đặt lịch</a>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="flex justify-center">
                           <span class="g-color--primary">Hiện tại chưa có lịch học!</span> 
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="g-text-center--xs g-margin-b-40--xs">
                <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $item['category_name']; ?></p>
                <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Khóa học tương tự</h2>
            </div>
            
            <?php if(!empty($relatedItems)): ?>
            
                <div class="swiper my-product-swiper">
              <div class="swiper-wrapper">
                    <?php foreach($relatedItems as $relatedItem): ?>
                        <a href="<?= base_url('course/detail/' . $relatedItem['slug']); ?>">
                            <div class="swiper-slide product-card">
                              <article>
                                    <div class="aspect-ratio aspect-4-3">
                                        <img class="img-responsive" src="<?= option('upload_folder'); ?>course/<?= $relatedItem['picture']; ?>" alt="<?= $relatedItem['name']; ?>" title="<?= $relatedItem['name']; ?>">
                                    </div>
                                    <div class="g-bg-color--white g-box-shadow__dark-lightest-v2 g-padding-x-20--xs g-padding-y-20--xs">
                                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2"><?= number_format($relatedItem['price'] - $relatedItem['price'] * $relatedItem['discount'] / 100); ?>đ</p>
                                        <h4 class="g-font-size-18--xs g-letter-spacing--1" title="<?= $relatedItem['name']; ?>"><a href="<?= base_url($slug . '/detail/' . $relatedItem['slug']); ?>" class="text-truncate-2-lines"><?= $relatedItem['name']; ?></a></h4>
                                        <div class="text-truncate-2-lines"><?= $relatedItem['description']; ?></div>
                                    </div>
                                </article>
                            </div>
                        </a>
                    <?php endforeach; ?>
              </div>
            </div>
            <?php else: ?>
                <div class="flex justify-center">
                   <span class="g-color--primary">Hiện tại chưa có khóa học tương tự!</span> 
                </div>
            <?php endif; ?>
        </div>
        <!--========== END SWIPER SLIDER ==========-->

        <!--========== PAGE CONTENT ==========-->
        
        
        
        <script>
          const swiper = new Swiper('.my-product-swiper', {
            loop: true,
            slidesPerView: 2,
            spaceBetween: 20,
            breakpoints: {
              768: {
                slidesPerView: 2, // Mobile
              },
              1024: {
                slidesPerView: 4, // Desktop
              }
            }
          });
        </script>

        <!-- End Google Map -->
        <?php
            Render::block('footer', [
                'layout' => 'layout_1',
                'active' => 'course',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>
        <script>
            document.querySelectorAll('.scroll-to').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault(); // Ngừng hành vi mặc định của liên kết
            
                    // Lấy phần tử đích dựa trên thuộc tính data-target
                    const targetId = this.getAttribute('data-target');
                    const targetElement = document.querySelector(targetId);
            
                    // Cuộn đến phần tử đó
                    targetElement.scrollIntoView({ behavior: 'smooth' });
                });
            });
        </script>
    </body>
</html>

