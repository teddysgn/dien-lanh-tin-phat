<?php
    namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $item['name']; ?> | <?= $settings['name']; ?></title>
   
    
     <meta name="description" content="Tìm hiểu về giảng viên <?= $item['name']; ?>, chuyên gia chứng khoán tại <?= $settings['name']; ?>.">
    <meta name="keywords" content="giảng viên chứng khoán, giảng viên tài chính, <?= $item['name']; ?>, phân tích chứng khoán, <?= $settings['name']; ?>, khóa học chứng khoán, giảng dạy chứng khoán">
    <meta name="author" content="<?= $settings['name']; ?>, Giảng viên <?= $item['name']; ?>">
  
    <!-- Open Graph (Facebook) -->
    <meta property="og:title" content="Giới thiệu Giảng viên <?= $item['name']; ?> - Chuyên gia Chứng khoán tại <?= $settings['name']; ?>">
    <meta property="og:description" content="<?= $item['description']; ?>">
    <meta property="og:image" content="<?= option('upload_folder'); ?>teacher/<?= $item['avatar'];?>">
    <meta property="og:url" content="<?= base_url('teacher/detail/' . $item['id']); ?>">
    <meta property="og:type" content="website">
  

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
        
    </style>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Person",
      "name": "<?= $item['name']; ?>",
      "jobTitle": "Giảng viên",
      "affiliation": {
        "@type": "Organization",
        "name": "<?= $settings['name']; ?>"
      },
      "description": "<?= $item['description']; ?>",
      "url": "<?= base_url(''); ?>",
      "image": "https://www.trangwebcuabacgiangvien.com/images/johndoe.jpg",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?= preg_replace('/^0/', '+84', $item['phone']); ?>",
        "contactType": "Giảng viên",
        "areaServed": "VN",
        "availableLanguage": "Vietnamese"
      },
      "knowsAbout": [
        "<?= $item['expertise']; ?>",
      ],
      "worksFor": {
        "@type": "Organization",
        "name": "<?= $settings['name']; ?>"
      }
    }
  </script>
    </script>
</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'layout_1',
                'active' => 'teacher',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== SWIPER SLIDER ==========-->

        <div class="container g-padding-y-80--xs g-padding-y-125--sm">
            <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                <div class="col-md-4 g-hor-centered-row__col" style="vertical-align: top">
                    <div class="wow fadeInLeft" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible;">
                        <img class="img-responsive" style="width: 100%" src="<?= option('upload_folder'); ?>teacher/<?= $item['avatar']; ?>" alt="<?= $item['name']; ?>">
                    </div>
                </div>
                <div class="col-md-1"></div>
                <div class="col-md-7 g-hor-centered-row__col" style="vertical-align: top">
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $item['category_name']; ?></p>
                    <h1 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs g-font-family--playfair"><?= $item['name']; ?></h1>
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0">Thông tin cá nhân</p>
                    <ul>
                        <li>Họ tên: <?= $item['name']; ?></li>
                        <li>Ngày sinh: <?= date("d/m/Y", strtotime($item['birthday'])); ?></li>
                        <li>Chức vụ: <?= $item['position']; ?></li>
                        <li>Giảng dạy tại <?= $settings['name']; ?> từ năm: <?= $item['start_work']; ?></li>
                        <li>Email: <a href="mailto:<?= $item['email']; ?>"><?= $item['email']; ?></a></li>
                        <li>Số điện thoại: <a href="tel:<?= $item['phone']; ?>"><?= $item['phone']; ?></a></li>
                    </ul>
                    
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0 mt-2">Kinh nghiệm giảng dạy</p>
                    <ul>
                        <?php foreach($experiences as $experience): ?>
                            <li><?= $experience; ?></li>
                        <?php endforeach;?>
                    </ul>
                    
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0 mt-2">Chuyên môn</p>
                    <ul>
                        <li><?= $item['expertise']; ?></li>
                    </ul>
                    
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0 mt-2">Bằng cấp & chứng chỉ</p>
                    <ul>
                        <?php foreach($degrees as $degree): ?>
                            <li><?= $degree; ?></li>
                        <?php endforeach;?>
                    </ul>
                    
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0 mt-2">Thành tựu</p>
                    <ul>
                        <?php foreach($achievements as $achievement): ?>
                            <li><?= $achievement; ?></li>
                        <?php endforeach;?>
                    </ul>
                    
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mt-2">Liên hệ</p>
                        
                    <div class="flex">
                        <a href="tel:<?= $item['phone']; ?>"><img title="Phone" width="40" src="<?= option('upload_folder'); ?>socials/Phone.png"></a>
                        <?php foreach($socials_teacher as $key => $value): ?>
                        <a href="<?= $value['link']; ?>" class="ml-2"><img title="<?= $value['name']; ?>" width="40" src="<?= option('upload_folder'); ?>socials/<?= $value['name']; ?>.png"></a>
                    <?php endforeach;?>
                    </div>
                    
                    <br>
                    <br>
                    
                    <p class="g-font-size-18--xs g-font-weight--700 g-color--primary g-letter-spacing--1 mb-0 mt-2">Giới thiệu</p>
                    
                    <?= nl2br($item['description']); ?>
                    
                 


                    
                </div>
            </div>
        </div>
        
        <?php
            Render::block('footer', [
                'layout' => 'layout_1',
                'active' => 'teacher',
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

