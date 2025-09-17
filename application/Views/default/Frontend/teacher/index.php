<?php
    namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Giảng viên | <?= $settings['name']; ?></title>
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
        
    </style>
</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'default',
                'active' => 'teacher',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== SWIPER SLIDER ==========-->
        <div class="js__parallax-window" style="background: url(<?= option('upload_folder'); ?>1920x1080/06.jpg) 50% 0 no-repeat fixed;">
            <div class="g-container--md g-text-center--xs g-padding-y-150--xs">
                <div class="g-margin-b-60--xs">
                    <h1 class="g-font-size-40--xs g-font-size-50--sm g-font-size-70--md g-color--white g-letter-spacing--1 g-margin-b-30--xs">Giảng viên</h1>
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--white-opacity g-letter-spacing--2">Đội ngũ giảng viên tại <?= $settings['name']; ?></p>
                </div>
                <a href="#js__scroll-to-section">
                    <span class="s-icon s-icon--md s-icon--white-brd g-radius--circle ti-angle-double-down"></span>
                </a>
            </div>
        </div>
        
        <div id="js__scroll-to-section" class="container g-padding-y-80--xs g-padding-y-125--sm">
            <div class="row g-row-col--0">
                <?php if(!empty($items['data'])):?>
                    <?php foreach($items['data'] as $item): ?>
                        <div class="col-md-3 col-xs-6 g-full-width--xs">
                            <a href="<?= base_url('teacher/detail/' . $item['id']); ?>">
                                <div class="wow fadeInUp animated" data-wow-duration=".3" data-wow-delay=".4s" style="visibility: visible; animation-delay: 0.4s; animation-name: fadeInUp;">
                                    <!-- Team -->
                                    <div class="s-team-v1">
                                        <img class="img-responsive g-width-100-percent--xs" src="<?= option('upload_folder'); ?>teacher/<?= $item['avatar']?>" alt="avatar">
                                        <div class="g-text-center--xs g-bg-color--white g-padding-x-30--xs g-padding-y-40--xs">
                                            <h4 class="g-font-size-18--xs g-margin-b-5--xs"><?= $item['name']; ?></h4>
                                            <span class="g-font-size-15--xs g-color--text"><i><?= $item['expertise']; ?></i></span>
                                        </div>
                                    </div>
                                    <!-- End Team -->
                                </div> 
                            </a>
                        </div>
                    <?php endforeach;?>
                <?php else: ?>
                    <div class="col-sm-12 g-margin-b-30--xs g-margin-b-0--md g-text-center--xs">
                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2">Dội ngũ giảng viên đang cập nhật!!!</p>
                    </div>
                <?php endif;?>
                
            </div>
        </div>
        <!--========== END SWIPER SLIDER ==========-->

        <!--========== PAGE CONTENT ==========-->
       

        <?php
            Render::block('footer', [
                'layout' => 'default',
                'active' => 'teacher',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>


        <!--========== JAVASCRIPTS (Load javascripts at bottom, this will reduce page load time) ==========-->
        <?= \System\Libraries\Render::renderAsset('footer', 'frontend') ?> <script>
          window.addEventListener('DOMContentLoaded', () => {
            const section = document.getElementById('js__scroll-to-section');
            if (section) {
              section.scrollIntoView({ behavior: 'smooth' });
            }
          });
        </script>

    </body>
</html>

