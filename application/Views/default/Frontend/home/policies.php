<?php
    namespace System\Libraries;
    
    $name = $settings['name'];
    $url = public_url();
    $logo = public_url(option('upload_folder') . 'settings/' . $settings['logo']);
    $description = $settings['about'];
    
    $address = $settings['address'];
    $parts = explode(',', $address);
    
    $phone = preg_replace('/^0/', '+84', $phones[0]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Chính sách tại <?= $settings['name']; ?> | <?= $settings['name']; ?></title>
    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    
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

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">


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
                'layout' => 'layout_1',
                'active' => 'policies',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== PAGE CONTENT ==========-->
        <div id="js__scroll-to-section" class="container md:px-24 lg:px-36 g-padding-y-80--xs g-padding-y-125--sm">
            <h1 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Chính sách tại <?= $settings['name']; ?></h2>
            <p class="g-font-size-12--xs g-margin-b-40--xs">Cập nhật lần cuối: 27/04/2025</p>
            <div class="row g-margin-b-50--xs">
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">1. CHÍNH SÁCH QUYỀN RIÊNG TƯ</h2>
                    <p class="g-font-size-14--xs ml-8">Chúng tôi cam kết bảo vệ sự riêng tư và bảo mật thông tin của bạn. Chính sách này mô tả cách thức chúng tôi thu thập, sử dụng và bảo vệ thông tin cá nhân của bạn khi bạn sử dụng các dịch vụ của AFT.</p>
                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">1.1. Thông tin thu thập</h3>
                    <p class="g-font-size-14--xs ml-16">Chúng tôi có thể thu thập thông tin cá nhân của bạn khi bạn đăng ký tài khoản, tham gia khóa học, hoặc tương tác với các dịch vụ của chúng tôi, bao gồm nhưng không giới hạn ở tên, địa chỉ email, số điện thoại và các thông tin thanh toán.</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">1.2. Mục đích sử dụng</h3>
                    <p class="g-font-size-14--xs ml-16">Chúng tôi sử dụng thông tin của bạn để cung cấp dịch vụ, cải thiện trải nghiệm học tập, gửi thông báo về các khóa học mới, và hỗ trợ khách hàng.</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">1.3. Chia sẻ thông tin</h3>
                    <p class="g-font-size-14--xs ml-16">AFT không bán hoặc chia sẻ thông tin cá nhân của bạn với bên thứ ba, trừ khi cần thiết để cung cấp dịch vụ cho bạn (chẳng hạn như qua các đối tác thanh toán).</p>
                </div>
                
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">2. CHÍNH SÁCH BẢO MẬT</h2>
                    <p class="g-font-size-14--xs ml-8">Chúng tôi cam kết bảo đảm an toàn thông tin cho quý khách hàng khi cung cấp thông tin cá nhân cho công ty chúng tôi. Chúng tôi cam kết không trao đổi mua bán thông tin khách hàng vì mục đích thương mại. Mọi sự chia sẻ và sử dụng thông tin khách hàng chúng tôi cam kết thực hiện theo chính sách bảo mật của công ty. Chúng tôi cam kết sẽ khiến quý khách cảm thấy tin tưởng và hài lòng về bảo mật thông tin cá nhân khi tham gia và sử dụng những dịch vụ của công ty chúng tôi</p>
                    
                    <p class="g-font-size-14--xs ml-8">Bạn có trách nhiệm bảo mật thông tin đăng nhập của mình, bao gồm tên người dùng và mật khẩu.</p>
                    
                </div>
                
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">3. CHÍNH SÁCH HOÀN TIỀN</h2>
                    <p class="g-font-size-14--xs ml-8">Chính sách hoàn tiền của chúng tôi áp dụng trong trường hợp bạn không hài lòng với khóa học đã đăng ký.</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">3.1. Thời gian hoàn tiền</h3>
                    <p class="g-font-size-14--xs ml-16">Bạn có thể yêu cầu hoàn tiền trong vòng 7 ngày sau khi mua khóa học, miễn là bạn chưa hoàn thành khóa học.</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">3.2. Điều kiện hoàn tiền</h3>
                    <p class="g-font-size-14--xs ml-16">Để được hoàn tiền, bạn phải yêu cầu qua email tại <a href="mailto:<?= $emails[0]; ?>"><?= $emails[0]; ?></a> và cung cấp lý do rõ ràng về việc yêu cầu hoàn tiền.</p>
                </div>
                
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">4. CHÍNH SÁCH VẬN CHUYỂN</h2>
                     <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">4.1. Sản phẩm vật lý</h3>
                    <p class="g-font-size-14--xs ml-16">Nếu bạn mua tài liệu học tập hoặc sách giáo khoa vật lý từ AFT, chúng tôi sẽ giao hàng theo chính sách vận chuyển của chúng tôi. Phí vận chuyển sẽ được tính thêm tùy theo khu vực của bạn.</p>
                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">4.2. Khóa học trực tuyến</h3>
                    <p class="g-font-size-14--xs ml-16">Các khóa học trực tuyến không yêu cầu vận chuyển và bạn sẽ có quyền truy cập ngay lập tức sau khi hoàn tất thanh toán.</p>
                </div>
                
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">5. SỬ DỤNG DỊCH VỤ</h2>
                    <p class="g-font-size-14--xs ml-8">Bằng việc sử dụng các dịch vụ của AFT, bạn đồng ý với các điều khoản và điều kiện sử dụng của chúng tôi. Các dịch vụ của chúng tôi bao gồm các khóa học chứng khoán, các bài giảng trực tuyến, và tài liệu học tập.</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">5.1. Quyền truy cập</h3>
                    <p class="g-font-size-14--xs ml-16">Bạn có thể truy cập một số nội dung miễn phí trên trang web của chúng tôi, nhưng để tham gia các khóa học chuyên sâu, bạn cần đăng ký và thanh toán phí.</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">5.2. Chính sách sử dụng hợp pháp</h3>
                    <p class="g-font-size-14--xs ml-16">Bạn đồng ý không sử dụng dịch vụ của chúng tôi cho bất kỳ mục đích vi phạm pháp luật hoặc hành vi gian lận nào.</p>
                </div>
                
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">6. ĐẢM BẢO VỀ NỘI DUNG HỌC TẬP</h2>
                    <p class="g-font-size-14--xs ml-8">Chúng tôi cam kết cung cấp các khóa học chất lượng và tài liệu giáo dục được phát triển bởi các chuyên gia chứng khoán. Tuy nhiên, bạn cần hiểu rằng:</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">6.1. Thông tin chỉ mang tính chất tham khảo</h3>
                    <p class="g-font-size-14--xs ml-16">Mọi thông tin trong các khóa học của chúng tôi chỉ mang tính chất tham khảo và không thể thay thế lời khuyên chuyên môn từ các chuyên gia đầu tư hoặc tư vấn tài chính.</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">6.2. Rủi ro đầu tư</h3>
                    <p class="g-font-size-14--xs ml-16">Việc sử dụng thông tin từ các khóa học để đầu tư chứng khoán sẽ chịu rủi ro. Chúng tôi không chịu trách nhiệm đối với bất kỳ tổn thất tài chính nào phát sinh từ các quyết định đầu tư của bạn.</p>
                </div>
                
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">7. QUYỀN SỞ HỮU TRÍ TUỆ</h2>
                    <p class="g-font-size-14--xs ml-8">Tất cả tài liệu, khóa học và nội dung học tập trên trang web của AFT đều thuộc quyền sở hữu trí tuệ của AFT hoặc các đối tác cung cấp dịch vụ cho AFT. Bạn không được sao chép, phân phối hoặc sử dụng lại các tài liệu này mà không có sự đồng ý của AFT.</p>
                </div>
                
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">8. CAM KẾT VÀ TRÁCH NHIỆM CỦA NGƯỜI DÙNG</h2>
                    <p class="g-font-size-14--xs ml-8">Bạn đồng ý không sử dụng dịch vụ của AFT để thực hiện các hành động trái pháp luật hoặc vi phạm quyền sở hữu trí tuệ. Bạn có trách nhiệm bảo mật thông tin tài khoản và mật khẩu của mình.</p>
                </div>
                
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">9. CÁC ĐIỀU KHOẢN KHÁC</h2>
                    <p class="g-font-size-14--xs ml-8">AFT có quyền thay đổi các điều khoản này bất kỳ lúc nào mà không cần thông báo trước. Mọi thay đổi sẽ được thông báo trên trang web và có hiệu lực ngay sau khi được công bố.</p>
                </div>


            </div>
        </div>
    
        <!--========== END PAGE CONTENT ==========-->

        <?php
            Render::block('footer', [
                'layout' => 'layout_1',
                'active' => 'policies',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
        
    </body>
</html>



