<?php
    namespace System\Libraries;
?>
<header class="navbar-fixed-top s-header js__header-sticky js__header-overlay">
    <!-- Navbar -->
    <div class="s-header__navbar">
        <div class="s-header__container">
            <div class="s-header__navbar-row flex items-center justify-between lg:justify-normal">
                <div class="s-header__navbar-row-col">
                    <!-- Logo -->
                    <div class="s-header__logo">
                        <a href="<?= base_url(); ?>" class="s-header__logo-link">
                            <img width="40" class="s-header__logo-img s-header__logo-img-default" src="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>" alt="Logo">
                            <img width="40" class="s-header__logo-img s-header__logo-img-shrink" src="<?= option('upload_folder'); ?>settings/<?= $settings['logo']; ?>" alt="Logo">
                        </a>
                    </div>
                    <!-- End Logo -->
                </div>
                <!-- Menu Desktop (ẩn trên tablet và mobile) -->
                <div id="menu-main" class="hidden lg:flex justify-center w-full space-x-4 items-center relative z-50">
                  <a href="<?= base_url(); ?>" class="menu-link text-white hover:text-gray-300 hover:underline transition">Trang chủ</a>
                  <a href="<?= base_url('blog'); ?>" class="menu-link text-white hover:text-gray-300 hover:underline transition">Tin tức</a>
                  <a href="<?= base_url('course'); ?>" class="menu-link text-white hover:text-gray-300 hover:underline transition">Khóa học</a>
                  <a href="<?= base_url('teacher'); ?>" class="menu-link text-white hover:text-gray-300 hover:underline transition">Giảng viên</a>
                  <a href="<?= base_url('booking'); ?>" class="menu-link text-white hover:text-gray-300 hover:underline transition">Đặt lịch</a>
                  <a href="<?= user_url('profile'); ?>" class="menu-link text-white hover:text-gray-300 hover:underline transition">Tài khoản</a>
                 
                
                  <!-- Dropdown -->
                  <div class="relative">
                    <button id="dropdownButton" class="menu-link text-white hover:text-gray-300 hover:underline transition focus:outline-none">
                      Khác
                    </button>
                    <div id="dropdownMenu" class="absolute left-0 mt-2 hidden flex-col space-y-1 bg-white text-black shadow-md rounded-md min-w-[10rem] z-50">
                      <a href="<?= base_url('about'); ?>" class="block px-4 py-1 hover:bg-gray-100">Giới thiệu</a>
                      <a href="<?= base_url('contact'); ?>" class="block px-4 py-1 hover:bg-gray-100">Liên hệ</a>
                      <a href="<?= base_url('questions'); ?>" class="block px-4 py-1 hover:bg-gray-100">Hỏi đáp</a>
                      <a href="<?= base_url('policies'); ?>" class="block px-4 py-1 hover:bg-gray-100">Chính sách</a>
                      <a href="<?= base_url('terms'); ?>" class="block px-4 py-1 hover:bg-gray-100">Điều khoản</a>
                      <a href="<?= base_url('service'); ?>" class="block px-4 py-1 hover:bg-gray-100">Dịch vụ</a>
                    </div>
                  </div>
                </div>

                <div class="s-header__navbar-row-col lg:hidden">
                    <!-- Trigger -->
                    <a href="javascript:void(0);" class="s-header__trigger js__trigger">
                        <span class="s-header__trigger-icon"></span>
                        <svg x="0rem" y="0rem" width="3.125rem" height="3.125rem" viewbox="0 0 54 54">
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
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'home' ? '-is-active' : ''; ?>" href="<?= base_url()?>">Trang chủ</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'blog' ? '-is-active' : ''; ?>" href="<?= base_url('blog')?>">Tin tức</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'course' ? '-is-active' : ''; ?>" href="<?= base_url('course')?>">Khóa học</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'teacher' ? '-is-active' : ''; ?>" href="<?= base_url('teacher')?>">Giảng viên</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'about' ? '-is-active' : ''; ?>" href="<?= base_url('about')?>">Giới thiệu</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'contact' ? '-is-active' : ''; ?>" href="<?= base_url('contact')?>">Liên hệ</a></li>
                </ul>
                <!-- End Menu List -->

                <!-- Menu List -->                                
                 <ul class="list-unstyled s-header__nav-menu">
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'questions' ? '-is-active' : ''; ?>" href="<?= base_url('questions')?>">Hỏi đáp</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'policies' ? '-is-active' : ''; ?>" href="<?= base_url('policies')?>">Chính sách</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'terms' ? '-is-active' : ''; ?>" href="<?= base_url('terms')?>">Điều khoản</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'booking' ? '-is-active' : ''; ?>" href="<?= base_url('booking')?>">Đặt lịch</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'service' ? '-is-active' : ''; ?>" href="<?= base_url('service')?>">Dịch vụ</a></li>
                    <li class="s-header__nav-menu-item"><a class="s-header__nav-menu-link s-header__nav-menu-link-divider <?= $active == 'profile' ? '-is-active' : ''; ?>" href="<?= user_url('profile')?>">" href="<?= user_url('profile')?>">Tài khoản</a></li>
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
                            <img loading="lazy" width="40" src="<?= option('upload_folder'); ?>socials/<?= $social['name'];?>.png">
                        </a>
                    </li>
                <?php endif; ?>
            <?php endforeach;?>
        </ul>
        <!-- End Action -->
    </div>
    <!-- End Overlay -->
</header>