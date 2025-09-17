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
    <title>Liên hệ | <?= $settings['name']; ?></title>
   
    
    <meta name="description" content="Liên hệ <?= $name; ?> để được tư vấn, hỗ trợ kỹ thuật, hoặc hợp tác phát triển. Chúng tôi luôn sẵn sàng phản hồi nhanh chóng.">
    <meta name="keywords" content="liên hệ, liên hệ <?= $name; ?>, hỗ trợ, tư vấn, contact <?= $name; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= base_url('contact'); ?>" />
    
    <!-- Open Graph -->
    <meta property="og:title" content="Liên hệ với <?= $name; ?>" />
    <meta property="og:description" content="Kết nối ngay với đội ngũ <?= $name; ?> để được hỗ trợ tận tình." />
    <meta property="og:image" content="<?= $logo; ?>" />
    <meta property="og:url" content="<?= base_url('contact'); ?>" />
    <meta property="og:type" content="website" />

   <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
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
          "@type": "ContactPage",
          "mainEntity": {
            "@type": "Organization",
            "name": "<?= $name ?>",
            "url": "<?= $url; ?>",
            "contactPoint": {
              "@type": "ContactPoint",
              "telephone": "<?= $phone; ?>",
              "contactType": "Customer Service",
              "areaServed": "VN",
              "availableLanguage": ["Vietnamese"]
            }
          }
        }
    </script>

</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'default',
                'active' => 'contact',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== PAGE CONTENT ==========-->
        <div class="g-position--relative g-bg-color--primary">
            <div class="g-container--md g-padding-y-100--xs">
                <div class="g-text-center--xs g-margin-t-50--xs g-margin-b-80--xs">
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--white-opacity g-letter-spacing--2 g-margin-b-25--xs"><?= $name; ?></p>
                    <h1 class="g-font-size-32--xs g-font-size-36--sm g-color--white g-font-family--playfair">THÔNG TIN LIÊN HỆ</h1>
                </div>
                <div class="row g-row-col--5">
                    <div class="col-xs-4 g-full-width--xs g-margin-b-50--xs g-margin-b-0--sm">
                        <div class="g-text-center--xs">
                            <i class="g-display-block--xs g-font-size-40--xs g-color--white-opacity g-margin-b-30--xs ti-headphone-alt"></i>
                            <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs">Số điện thoại</h4>
                            <?php foreach($phones as $phone):?>
                                <p class="g-color--white-opacity mb-0"><?= $phone; ?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-xs-4 g-full-width--xs g-margin-b-50--xs g-margin-b-0--sm">
                        <div class="g-text-center--xs">
                            <i class="g-display-block--xs g-font-size-40--xs g-color--white-opacity g-margin-b-30--xs ti-email"></i>
                            <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs">Email</h4>
                             <?php foreach($emails as $email):?>
                                <p class="g-color--white-opacity mb-0"><?= $email; ?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-xs-4 g-full-width--xs g-margin-b-50--xs g-margin-b-0--sm">
                        <div class="g-text-center--xs">
                            <i class="g-display-block--xs g-font-size-40--xs g-color--white-opacity g-margin-b-30--xs ti-map-alt"></i>
                            <h4 class="g-font-size-18--xs g-color--white g-margin-b-5--xs">Địa chỉ</h4>
                            <p class="g-color--white-opacity"><?= $settings['address']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <img class="s-mockup-v2" src="<?= option('upload_folder'); ?>mockups/pencil-01.png" alt="Mockup Image">
        </div>
        <!--<div id="map-container">-->
        <!--    <iframe id="map" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>-->
        <!--</div>-->
        
        <!-- Vùng để hiển thị bản đồ -->
        
        <?= ($settings['iframe']); ?>

        <style>
            iframe {
                width: 100%;
                height: 750px;
            }
        </style>
    
        <!--========== END PAGE CONTENT ==========-->

                
        <?php
            Render::block('footer', [
                'layout' => 'default',
                'active' => 'contact',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsXUGTFS09pLVdsYEE9YrO2y4IAncAO2U"></script>
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
        
    </body>
</html>

