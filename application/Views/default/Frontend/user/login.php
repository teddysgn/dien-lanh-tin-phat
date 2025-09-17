<?php
    namespace System\Libraries;
    if (Session::has_flash('error')){
        $error = Session::flash('error');
    }
    
    if (Session::has_flash('success')){
        $success = Session::flash('success');
    }
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <title>Đăng nhập | <?= $settings['name']; ?></title>
   <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <style>
        #mCSB_1_container {
            height: 100%;
        }
    </style>
      <?php if(!empty($success)): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: '<?= $success;?>',
                    text: 'Hãy sử dụng tài khoản vừa đăng ký để đăng nhập',
                    confirmButtonText: 'Đóng',
                });
            });
        </script>
    <?php endif; ?>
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
                    <h1 class="g-font-size-32--xs g-font-size-36--md">Đăng nhập</h1>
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
                <form action="<?= user_url('login'); ?>" method="post" id="login-form">
                    <div class="row d-flex justify-center">
                        <div class="col-md-6 g-margin-b-20--xs g-margin-b-0--md">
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
                        </div>
                        <div class="g-text-center--xs">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                            <button type="submit" class="text-uppercase s-btn g-font-size-16--xs s-btn--md s-btn--primary-bg g-padding-x-80--xs">Đăng nhập</button>
                        </div>
                        <div class="col-md-6 my-4">
                            <hr>
                        </div>
                    </div>
                    <div class="g-text-center--xs">
                        <p>Bạn chưa có tài khoản?</p>
                        <a href="<?= user_url('register'); ?>" class="text-uppercase s-btn g-font-size-16--xs s-btn--md s-btn--dark-bg g-padding-x-80--xs">Đăng ký</a>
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

