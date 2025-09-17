<?php
    namespace System\Libraries;
?>        
        
        <!-- End Feedback Form -->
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
                                <li><a class="g-font-size-15--xs <?= $active == 'home' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url(); ?>">Trang chủ</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'about' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('about'); ?>">Giới thiệu</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'contact' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('contact'); ?>">Liên hệ</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'booking' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('booking'); ?>">Đặt lịch</a></li>
                            </ul>
                        </div>
                         <div class="col-lg-2 g-margin-b-40--xs g-margin-b-0--md">
                            <ul class="list-unstyled g-ul-li-tb-5--xs g-margin-b-0--xs">
                                <li><a class="g-font-size-15--xs <?= $active == 'blog' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('blog'); ?>">Tin tức</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'course' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('course'); ?>">Khóa học</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'teacher' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('teacher'); ?>">Giảng viên</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'account' ? 'active' : 'g-color--white-opacity';?>" href="<?= user_url('account'); ?>">Tài khoản</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-2 g-margin-b-40--xs g-margin-b-0--md">
                            <ul class="list-unstyled g-ul-li-tb-5--xs g-margin-b-0--xs">
                                <li><a class="g-font-size-15--xs <?= $active == 'policies' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('policies'); ?>">Chính sách</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'terms' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('terms'); ?>">Điều khoản</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'service' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('service'); ?>">Dịch vụ</a></li>
                                <li><a class="g-font-size-15--xs <?= $active == 'questions' ? 'active' : 'g-color--white-opacity';?>" href="<?= base_url('questions'); ?>">Hỏi đáp - FAQs</a></li>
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
                            <img class="g-width-100--xs g-height-auto--xs" src="<?= option('upload_folder'); ?>settings/<?= $settings['logo']; ?>" alt="Logo" loading="lazy">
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
<style>
    /* Kiểu CSS cho backdrop */
    .loader-backdrop {
        position: fixed;  /* Đảm bảo backdrop phủ toàn bộ màn hình */
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);  /* Màu nền mờ đen */
        display: flex;
        justify-content: center;  /* Căn giữa loader theo chiều ngang */
        align-items: center;  /* Căn giữa loader theo chiều dọc */
        z-index: 9999;  /* Đảm bảo backdrop nằm trên cùng */
    }

    /* Kiểu CSS cho loader */
    .loader {
        width: 50px;
        aspect-ratio: 1;
        border-radius: 50%;
        border: 8px solid;
        border-color: #fff #fff0;
        animation: l1 1s infinite;
    }

    /* Animation cho loader */
    @keyframes l1 {
        to {
            transform: rotate(.5turn);
        }
    }
    
    .swiper-slide-custom {
      width: 100%;
      border-radius: 0.75rem; /* tương đương với rounded-xl */
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08); /* shadow mặc định của Tailwind */
      transition: all 0.3s ease; /* hoặc bạn có thể thay đổi thời gian chuyển tiếp theo ý muốn */
    }

</style>


<script>
  const dropdownBtn = document.getElementById('dropdownButton');
  const dropdownMenu = document.getElementById('dropdownMenu');

  dropdownBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    dropdownMenu.classList.toggle('hidden');
  });

  // Ẩn dropdown nếu click ra ngoài
  document.addEventListener('click', function (e) {
    if (!dropdownMenu.contains(e.target) && !dropdownBtn.contains(e.target)) {
      dropdownMenu.classList.add('hidden');
    }
  });
</script>

<script>
  const menuLinks = document.querySelectorAll('#menu-main .menu-link');

  window.addEventListener('scroll', () => {
    const isScrolled = window.scrollY >= 15;

    menuLinks.forEach(link => {
      if (isScrolled) {
        link.classList.remove('text-white');
        link.classList.add('text-gray-900');
        link.classList.remove('hover:text-gray-300');
        link.classList.add('hover:text-gray-600');
      } else {
        link.classList.add('text-white');
        link.classList.remove('text-gray-900');
        link.classList.add('hover:text-gray-300');
        link.classList.remove('hover:text-gray-600');
      }
    });
  });
</script>