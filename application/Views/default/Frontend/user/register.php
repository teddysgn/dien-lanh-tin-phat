<?php
    namespace System\Libraries;
    
    if (Session::has_flash('error')){
        $error = Session::flash('error');
    }
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <title>Đăng ký | <?= $settings['name']; ?></title>
    
     <meta name="description" content="Tạo tài khoản miễn phí tại <?= $settings['name']; ?> để bắt đầu hành trình trải nghiệm các tính năng học tập, quản lý và theo dõi tiện lợi." />
      <meta name="keywords" content="đăng ký tài khoản, tạo tài khoản miễn phí,  <?= $settings['name']; ?>, đăng ký học" />
      <meta name="robots" content="index, follow" />
    
      <!-- Open Graph -->
      <meta property="og:title" content="Đăng ký tài khoản miễn phí |  <?= $settings['name']; ?>" />
      <meta property="og:description" content="Bắt đầu hành trình học tập với tài khoản miễn phí từ TenBrand." />
      <meta property="og:image" content="<?= public_url(option('upload_folder') . 'settings/' . $settings['logo']); ?>" />
      <meta property="og:url" content="<?= user_url('register'); ?>" />
      <meta property="og:type" content="website" />
  
    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    
    <?php if(!empty($error)): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: '<?= $error;?>',
                    text: 'Đăng ký thất bại. Vui lòng thử lại.',
                    confirmButtonText: 'Đóng',
                });
            });
        </script>
    <?php endif; ?>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    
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
                'layout' => 'layout_1',
                'active' => 'user',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== PAGE CONTENT ==========-->
      

        <!-- Feedback Form -->
        <div class="g-bg-color--sky-light">
            <div class="container g-padding-y-80--xs g-padding-y-125--sm">
                <div class="g-text-center--xs g-margin-b-80--xs">
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $settings['name']; ?></p>
                    <h1 class="g-font-size-32--xs g-font-size-36--md">Đăng ký</h1>
                </div>
                <?php if (!empty($error)): ?>
                    <div class="row justify-center d-flex">
                        <div class="alert error col-md-5">
                            <span class="alert-icon">⚠️</span>
                            <span class="alert-text"><?= $error; ?></span>
                            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
                        </div>
                    </div>
                <?php endif; ?>
                <form action="<?= user_url('register'); ?>" method="post" id="register-form">
                    <div class="row d-flex justify-center">
                        <div class="col-md-5 g-margin-b-20--xs g-margin-b-0--md">
                            <div class="g-margin-b-20--xs">
                                <input type="text" name="username" class="form-control s-form-v2__input validate" placeholder="Username (*)" data-error="#username-error" data-msg="Vui lòng nhập Username.">
                                <small class="text-danger" id="username-error"></small>
                                <?php if (!empty($errors['username'])): ?>
                                    <?php foreach ($errors['username'] as $error): ?>
                                        <small class="error-message"><?= $error; ?></small>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <div class="g-margin-b-20--xs">
                                <input type="password" name="password" class="form-control s-form-v2__input validate" placeholder="Password (*)" data-error="#password-error" data-msg="Vui lòng nhập Password.">
                                <small class="text-danger" id="password-error"></small>
                                <?php if (!empty($errors['password'])): ?>
                                    <?php foreach ($errors['password'] as $error): ?>
                                        <small class="error-message"><?= $error; ?></small>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <div class="g-margin-b-20--xs">
                                <input type="password" name="confirm" class="form-control s-form-v2__input validate" placeholder="Nhập lại password (*)" data-error="#confirm-error" data-msg="Vui lòng nhập lại Password.">
                                <small class="text-danger" id="confirm-error"></small>
                                <?php if (!empty($errors['confirm'])): ?>
                                    <?php foreach ($errors['confirm'] as $error): ?>
                                        <small class="error-message"><?= $error; ?></small>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <p>Bằng cách đăng ký tài khoản, bạn chắc chắn rằng đã đọc và hiểu các <a href="<?= base_url('terms')?>">Điều khoản sử dụng</a> & <a href="<?= base_url('policies')?>">Chính sách</a> của <?= $settings['name']; ?>.</p>
                        </div>
                        <div class="g-text-center--xs">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                            
                            <button type="submit" class="text-uppercase s-btn g-font-size-16--xs s-btn--md s-btn--primary-bg g-padding-x-80--xs mt-2">Đăng ký</button>
                        </div>
                        <div class="col-md-5 my-4">
                            <hr>
                        </div>
                    </div>
                    <div class="g-text-center--xs">
                        <p>Bạn đã có tài khoản?</p>
                        <a href="<?= user_url('login'); ?>" class="text-uppercase s-btn g-font-size-16--xs s-btn--md s-btn--dark-bg g-padding-x-80--xs">Đăng nhập</a>
                    </div>
                </form>
            </div>
        </div>
        
        <?php
            Render::block('footer', [
                'layout' => 'layout_1',
                'active' => 'account',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">
        <script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
        <!--========== JAVASCRIPTS (Load javascripts at bottom, this will reduce page load time) ==========-->

    </body>
</html>

