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
    <title>Điều khoản sử dụng | <?= $settings['name']; ?></title>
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
                'active' => 'terms',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== PAGE CONTENT ==========-->
        <div id="js__scroll-to-section" class="container md:px-24 lg:px-36 g-padding-y-80--xs g-padding-y-125--sm">
            <h1 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Điều khoản sử dụng</h2>
            <p class="g-font-size-12--xs g-margin-b-40--xs">Cập nhật lần cuối: 27/04/2025</p>
            <div class="row g-margin-b-50--xs">
                <div class="col-sm-12 g-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">1. Thông báo quan trọng</h2>
                    <p class="g-font-size-14--xs ml-8">Các điều khoản trong dịch vụ này chứa một số thỏa thuận và yêu cầu giữa bạn và <?= $settings['name']; ?> (gọi tắt là AFT). Bằng việc truy cập, sử dụng và/hoặc mua bất kỳ sản phẩm nào qua các dịch vụ, hãy chắc chắn rằng bạn đã đọc và hiểu các điều khoản trong từng thỏa thuận và đã dành thời gian để xem xét các quyết định này.</p>
                </div>
                <div class="col-sm-12 gg-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">2. ĐIỀU KHOẢN SỬ DỤNG</h2>
                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">2.1. Dịch vụ của AFT</h3>
                    <p class="g-font-size-14--xs ml-16">AFT cung cấp các khóa học, tài liệu và cơ hội học hỏi về đầu tư chứng khoán, phân tích tài chính và các chủ đề liên quan. Bạn có thể truy cập vào các dịch vụ thông qua trang web, ứng dụng di động hoặc bất kỳ phương tiện nào hiện có hoặc phát minh sau này. Các dịch vụ này bao gồm khóa học về phân tích chứng khoán, tư vấn đầu tư, và các công cụ hỗ trợ học tập. Các dịch vụ này có thể thay đổi và cập nhật theo thời gian để đáp ứng nhu cầu học tập và yêu cầu ngành chứng khoán.</p>
                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">2.2. Dịch vụ của <?= $settings['name']; ?></h3>
                    <p class="g-font-size-14--xs ml-16">Chào mừng bạn đến với trang web AFT, <a href="<?= base_url();?>">www.AFT-edu.com.</a> Điều khoản này sẽ chi phối việc bạn sử dụng các trang web, ứng dụng di động và bất kỳ chương trình, công cụ, ứng dụng, phần mềm kỹ thuật, tính năng, trò chơi, trải nghiệm hoặc các tài liệu do AFT cung cấp trong lĩnh vực giáo dục chứng khoán. Các điều khoản này bao gồm Chính sách quyền riêng tư, được đưa vào đây để tham khảo. Các dịch vụ được cung cấp tùy thuộc vào việc bạn chấp nhận các điều khoản này. Các điều khoản này tạo thành một thỏa thuận ràng buộc về mặt pháp lý giữa bạn với AFT và bạn nên đọc kỹ các điều khoản này. Bạn đồng ý các điều khoản này bằng cách sử dụng các dịch vụ của AFT.</p>
                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">2.3. Quyền truy cập các dịch vụ</h3>
                    <p class="g-font-size-14--xs ml-16">Bạn có thể truy cập một số nội dung trên website mà không cần tạo tài khoản. Tuy nhiên, để truy cập một số phần và tính năng đặc biệt, chẳng hạn như các khóa học chuyên sâu, bạn sẽ được yêu cầu tạo tài khoản và đăng nhập vào dịch vụ. Bạn phải đảm bảo rằng các thông tin cung cấp cho AFT luôn chính xác và được cập nhật. Việc duy trì tính bảo mật của tài khoản và thông tin đăng nhập là trách nhiệm của bạn.</p>
                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">2.4. Quyền và nghĩa vụ khi tham gia khóa học</h3>
                    <p class="g-font-size-14--xs ml-16">Khi tham gia các khóa học chứng khoán hoặc sử dụng tài liệu học tập của AFT, bạn đồng ý rằng tất cả các tài liệu học và nội dung khóa học thuộc quyền sở hữu của AFT hoặc các đối tác cấp phép của AFT. Bạn không được phép sao chép, phân phối hoặc chia sẻ các tài liệu này mà không có sự đồng ý trước của <?= $settings['name']; ?>.</p>
                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">2.5. Nội dung người dùng</h3>
                    <p class="g-font-size-14--xs ml-16">Khi tham gia các diễn đàn, nhóm thảo luận hoặc gửi phản hồi về khóa học và các sản phẩm, bạn đồng ý rằng tất cả nội dung bạn đăng tải sẽ không vi phạm bản quyền hoặc bất kỳ quyền sở hữu trí tuệ nào. AFT có quyền xóa bất kỳ nội dung nào không phù hợp hoặc vi phạm các quy định của AFT.</p>
                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">2.6. Đánh giá và Bình luận</h3>
                    <p class="g-font-size-14--xs ml-16">AFT khuyến khích người dùng gửi đánh giá về các khóa học và tài liệu học. Mọi đánh giá cần phản ánh đúng trải nghiệm thực tế của bạn với dịch vụ của AFT. Bằng cách gửi nội dung của người dùng có chứa đánh giá về sản phẩm, bạn đồng ý rằng:</p>
                    
                    <ul>
                        <li class="g-font-size-14--xs ml-24 color-custom">Đánh giá tuân thủ các điều khoản.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Trên thực tế, bạn là người dùng sản phẩm hoặc dịch vụ đang được đánh giá và là người đã trải nghiệm sản phẩm.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Đánh giá phản ánh ý kiến ​​trung thực dựa trên trải nghiệm thực tế của bạn khi sử dụng sản phẩm.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Đánh giá sẽ được hiển thị khi AFT chấp nhận.</li>
                    </ul>
                    
                    <p class="g-font-size-14--xs ml-16">AFT có quyền không đăng hoặc xóa bất kỳ đánh giá nào khi:</p>
                    <ul>
                        <li class="g-font-size-14--xs ml-24 color-custom">Nội dung không phù hợp.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Không liên quan đến hàng hóa hoặc dịch vụ do AFT cung cấp.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Nội dung sai lệch hoặc gây hiểu lầm.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Quấy rối hoặc lạm dụng, không phù hợp về chủng tộc, giới tính, khuynh hướng tình dục, dân tộc hoặc các vấn đề về chính trị, quốc gia.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Phỉ báng, bôi nhọ hoặc vu khống.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Vi phạm các điều khoản.</li>
                    </ul>
                     <p class="g-font-size-14--xs ml-16">AFT cố gắng kiểm tra và hiển thị đánh giá trong khoảng thời gian hợp lý sau khi gửi thành công cho AFT. Nếu đánh giá không được hiển sau khi bạn gửi cho AFT, thì có thể đánh giá đó đã vi phạm điều khoản.</p>
                     <p class="g-font-size-14--xs ml-16">Xin lưu ý rằng đánh giá về dịch vụ có thể được người khác xem. AFT không thể đảm bảo rằng bạn sẽ có bất kỳ biện pháp khắc phục nào thông qua dịch vụ của AFT.</p>

                    
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">2.7. Vô hiệu hóa tài khoản</h3>
                    <p class="g-font-size-14--xs ml-16">Bạn đồng ý rằng AFT có thể, mà không cần thông báo trước, ngay lập tức chấm dứt, hạn chế quyền truy cập của bạn hoặc đình chỉ tài khoản của bạn dựa trên bất kỳ điều nào sau đây: </p>
                    <ul>
                        <li class="g-font-size-14--xs ml-24 color-custom">Vi phạm các Điều khoản.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Theo yêu cầu của cơ quan thực thi pháp luật.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Các vấn đề hoặc sự cố kỹ thuật hoặc bảo mật không lường trước được.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Thời gian không hoạt động kéo dài hoặc hoạt động gian lận, lừa đảo hoặc bất hợp pháp hoặc hoạt động khác mà AFT tin rằng có hại cho dịch vụ hoặc lợi ích kinh doanh của AFT.</li>
                        <li class="g-font-size-14--xs ml-24 color-custom">Phỉ báng, bôi nhọ hoặc vu khống.</li>
                    </ul>
                     <p class="g-font-size-14--xs ml-16">Bạn đồng ý rằng việc chấm dứt, hạn chế quyền truy cập và/hoặc đình chỉ sẽ được thực hiện theo quyết định riêng của AFT và AFT sẽ không chịu trách nhiệm với bạn hoặc bất kỳ bên thứ ba nào về việc chấm dứt, hạn chế quyền truy cập và/hoặc đình chỉ tài khoản của bạn.</p>
                     <p class="g-font-size-14--xs ml-16">Bạn có thể chấm dứt tài khoản của mình với AFT và các điều khoản này bất kỳ lúc nào bằng cách gửi email cho AFT theo địa chỉ <a href="mailto:<?= $emails[0]; ?>"><?= $emails[0]; ?></a></p>
                     <p class="g-font-size-14--xs ml-16">Sau khi chấm dứt, bạn sẽ không còn quyền truy cập vào tài khoản hoặc nội dung người dùng của mình nữa. AFT sẽ không có nghĩa vụ hỗ trợ bạn di chuyển dữ liệu hoặc nội dung người dùng của bạn và AFT có thể không lưu giữ bất kỳ bản sao lưu nào của bất kỳ nội dung người dùng nào của bạn. AFT sẽ không chịu trách nhiệm xóa nội dung người dùng của bạn.</p>
                
                    <h3 class="g-font-size-16--xs g-font-size-18--md g-font-weight--400 g-color--primary ml-8">2.8. Các điều khoản khác</h3>
                    <p class="g-font-size-14--xs ml-16">Các điều khoản này cấu thành toàn bộ thỏa thuận giữa bạn với AFT và điều chỉnh việc bạn sử dụng dịch vụ cũng như các giao dịch mua được thực hiện trên đó.</p>
                    <p class="g-font-size-14--xs ml-16">Các điều khoản này và các quyền, lợi ích và nghĩa vụ có trong đây hoàn toàn có thể được AFT chuyển nhượng và sẽ ràng buộc và có lợi cho những người kế nhiệm và người được chuyển nhượng của AFT. Bạn không được chuyển nhượng hoặc chuyển giao các điều khoản này, thông qua hoạt động của luật pháp hoặc cách khác, mà không có sự đồng ý trước bằng văn bản của AFT.</p>
                    <p class="g-font-size-14--xs ml-16">Không bên nào, cũng như bất kỳ luật sư nào của các bên, được coi là người soạn thảo thỏa thuận này nhằm mục đích giải thích bất kỳ điều khoản nào tại đây trong bất kỳ thủ tục tư pháp hoặc thủ tục nào khác có thể phát sinh giữa các bên.</p>
                    <p class="g-font-size-14--xs ml-16">Trừ khi có quy định rõ ràng khác trong các điều khoản này, sẽ không có bên thứ ba nào được hưởng lợi từ thỏa thuận này.</p>
                    <p class="g-font-size-14--xs ml-16">Bất kỳ sự từ bỏ điều khoản nào của trong các điều khoản này phải được thực hiện bằng văn bản.</p>
                    <p class="g-font-size-14--xs ml-16">Nếu bất kỳ điều khoản nào trong các điều khoản này được tòa án có thẩm quyền phán quyết là không hợp lệ, tòa án vẫn phải nỗ lực thực hiện ý định của các bên như được phản ánh trong điều khoản đó và các điều khoản khác trong các điều khoản này vẫn có hiệu lực đầy đủ.</p>
                    <p class="g-font-size-14--xs ml-16">Các tiêu đề trong điều khoản này chỉ nhằm mục đích thuận tiện và không có hiệu lực pháp lý hoặc hợp đồng.</p>

                
                
                </div>
                <div class="col-sm-12 gg-margin-b-30--xs g-margin-b-30--md g-margin-b-0--sm">
                    <h2 class="g-font-size-18--xs g-font-size-20--md g-font-weight--500 g-color--primary text-uppercase">3. BẢO VỆ QUYỀN LỢI CỦA NGƯỜI HỌC</h2>
                    <p class="g-font-size-14--xs ml-8">AFT cam kết bảo vệ quyền lợi của bạn khi tham gia các khóa học chứng khoán và sử dụng dịch vụ. Tất cả các khóa học đều được thiết kế và cung cấp bởi các chuyên gia có uy tín trong lĩnh vực chứng khoán, và AFT cam kết mang đến môi trường học tập chuyên nghiệp, an toàn.</p>
                </div>
            </div>
        </div>
    
        <!--========== END PAGE CONTENT ==========-->

        <?php
            Render::block('footer', [
                'layout' => 'layout_1',
                'active' => 'terms',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
        
    </body>
</html>

