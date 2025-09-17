<?php
    namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hỏi đáp - FAQs | <?= $settings['name']; ?></title>
    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    
    
    <meta name="description" content="Tổng hợp các câu hỏi thường gặp về khóa học, tài khoản và hỗ trợ tại <?= $settings['name']; ?>. Giải đáp nhanh chóng, dễ hiểu.">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="FAQ – Giải đáp thắc mắc thường gặp | <?= $settings['name']; ?>">
    <meta property="og:description" content="Tìm hiểu các thắc mắc phổ biến về khóa học và dịch vụ của <?= $settings['name']; ?>. Hỗ trợ học viên nhanh chóng và rõ ràng.">
    <meta property="og:url" content="<?= base_url('questions'); ?>">
    <meta property="og:image" content="<?= public_url(option('upload_folder') . 'settings/' . $settings['logo']); ?>">

  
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
      "@type": "FAQPage",
      "mainEntity": [
        <?php foreach($questions as $question): ?>
        {
          "@type": "Question",
          "name": "<?= $question['name']; ?>",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "<?= strip_tags($question['answer']); ?>"
          }
        },
        <?php endforeach; ?>
      ]
    }
    </script>
</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'layout_1',
                'active' => 'questions',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== PAGE CONTENT ==========-->
        <div id="js__scroll-to-section" class="g-container--md g-padding-y-80--xs g-padding-y-80--sm">
            <h1 class="g-font-size-32--xs g-font-size-36--md g-text-center--xs g-padding-y-40--xs g-font-family--playfair">Bạn đang gặp vấn đề gì?</h1>
            <div class="row g-margin-b-50--xs">
                <div class="col-sm-6 g-margin-b-30--xs g-margin-b-0--sm">
                    <p>Đây là nơi chúng tôi tổng hợp những thắc mắc phổ biến nhất từ khách hàng và người dùng về sản phẩm, dịch vụ hoặc hệ thống của Fat Education. Từ cách sử dụng cơ bản đến các vấn đề kỹ thuật nâng cao – tất cả đều được giải đáp rõ ràng, dễ hiểu và cập nhật thường xuyên.</p>
                    
                    <div class="s-faq__pseudo g-padding-y-40--xs">
                        <p class="g-color--primary g-font-family--playfair"><i>Đừng lo lắng về những vấn đề bạn đang gặp</i></p>
                        <div class="g-margin-l-70--xs">
                            <p class="g-color--primary g-font-family--playfair"><i>Fat Education sẽ giải quyết giúp bạn!</i></p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <p>Thay vì phải tra cứu thông tin rải rác ở nhiều nơi, bạn giờ đây chỉ cần truy cập một trang duy nhất để tìm thấy mọi thứ – từ hướng dẫn sử dụng cơ bản cho đến cách khắc phục các lỗi kỹ thuật nâng cao. Mỗi câu trả lời không chỉ giúp bạn giải quyết vấn đề cụ thể, mà còn mang lại góc nhìn tổng quan hơn về cách hệ thống hoạt động.</p>
                    <p>Chúng tôi tin rằng, khi bạn nắm được những thông tin tại đây, bạn không chỉ gỡ rối được vấn đề đang gặp phải, mà còn có thể khám phá thêm nhiều tính năng hay ho, tiện ích mà có thể trước đó bạn chưa từng để ý. Và nếu sau tất cả, bạn vẫn cần sự hỗ trợ trực tiếp, đừng ngần ngại liên hệ – đội ngũ của chúng tôi luôn sẵn sàng đồng hành cùng bạn 24/7.</p>
                </div>
            </div>
            <div class="g-text-center--xs">
                <p class="g-margin-b-5--xs">Trang Câu Hỏi Thường Gặp (FAQs) giúp bạn nhanh chóng tìm câu trả lời cho các thắc mắc phổ biến nhất về sản phẩm và dịch vụ. Nội dung tại đây được cập nhật thường xuyên, trình bày dễ hiểu và bám sát nhu cầu thực tế từ người dùng. Chúng tôi mong rằng bạn sẽ tiết kiệm được thời gian và sử dụng hệ thống hiệu quả hơn thông qua những thông tin có sẵn. Nếu vẫn chưa giải đáp được vấn đề, đừng ngần ngại liên hệ – đội ngũ hỗ trợ luôn sẵn sàng đồng hành cùng bạn.</p>
            </div>
        </div>
        
         <div class="s-faq g-bg-color--primary">
            <div class="container g-padding-y-80--xs">
                <div class="row">
                    <div class="col-sm-6">
                        <?php foreach($first_half as $item): ?>
                            <div class="cbp cbp-l-grid-faq js__grid-faq">
                                <div class="cbp-item buying">
                                    <div class="cbp-caption">
                                        <div class="s-faq-grid__divider cbp-caption-defaultWrap">
                                            <h2 class="s-faq-grid__title"><?= $item['name']?></h2>
                                        </div>
                                        <div class="cbp-caption-activeWrap">
                                            <div class="g-color--white-opacity">
                                                <?= $item['answer']?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;?>
                    </div>
                    <div class="col-sm-6">
                        <?php foreach($second_half as $item): ?>
                            <div class="cbp cbp-l-grid-faq js__grid-faq">
                                <div class="cbp-item buying">
                                    <div class="cbp-caption">
                                        <div class="s-faq-grid__divider cbp-caption-defaultWrap">
                                            <h2 class="s-faq-grid__title"><?= $item['name']?></h2>
                                        </div>
                                        <div class="cbp-caption-activeWrap">
                                            <div class="g-color--white-opacity">
                                                <?= $item['answer']?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;?>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Google Map -->
        <!--========== END PAGE CONTENT ==========-->

        <?php
            Render::block('footer', [
                'layout' => 'layout_1',
                'active' => 'questions',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>

    </body>
</html>

