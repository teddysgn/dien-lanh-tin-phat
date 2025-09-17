<?php
    use System\Libraries\Session;
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
      <link rel="shortcut icon" href="<?= option('upload_folder'); ?>settings/<?= $settings['logo']; ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <title>
         <?= $settings['name']; ?> | Admin | Đăng nhập
        </title>
        <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
        <link href="/public/assets/backend/icons.css" rel="stylesheet" type="text/css"/>
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
        <?= \System\Libraries\Render::renderAsset('head', 'backend') ?>
    </head>
    <body class="bg-theme" style="background-image: url(<?= option('upload_folder'); ?>bg-themes/1.png);">
        <!-- start loader -->
        <div id="pageloader-overlay" class="visible incoming">
            <div class="loader-wrapper-outer">
                <div class="loader-wrapper-inner" >
                    <div class="loader"></div>
                </div>
            </div>
        </div>
        <!-- end loader -->
        <!-- Start wrapper-->
        <div id="wrapper">
            <div class="loader-wrapper">
                <div class="lds-ring">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
            </div>
            <div class="card card-authentication1 mx-auto my-5">
                <div class="card-body">
                    <div class="card-content p-2">
                        <div class="text-center">
                            <img src="<?= option('upload_folder'); ?>settings/<?= $settings['logo']; ?>" width="80" alt="logo icon">
                        </div>
                        <div class="card-title text-uppercase text-center py-3">Đăng nhập</div>
                        <?php if (Session::has_flash('error')):?>
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert">×</button>
                                <div class="alert-danger">
                                    <i class="icon-danger"></i>
                                </div>
                                <div class="alert-message">
                                    <span><?= Session::flash('error') ?></span>
                                </div>
                            </div>
                        <?php endif;?>
                        <form method="POST" action="<?= auth_url('user/login')?>" id="login-form">
                            <div class="form-group">
                                <label for="username" class="sr-only">Username</label>
                                <div class="position-relative has-icon-right">
                                    <input type="text" id="username" name="username" class="form-control input-shadow validate" placeholder="Username (*)" data-error="#username-error" data-msg="Vui lòng nhập Username.">
                                    <small class="text-danger" id="username-error"></small>
                                    <div class="form-control-position">
                                        <i class="icon-user"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="password" class="sr-only">Password</label>
                                <div class="position-relative has-icon-right">
                                    <input type="password" id="password" name="password" class="form-control input-shadow validate" placeholder="Password (*)" data-error="#password-error" data-msg="Vui lòng nhập Password.">
                                    <small class="text-danger" id="password-error"></small>
                                    <div class="form-control-position">
                                        <i class="icon-lock"></i>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                            <button type="submit" class="btn btn-light btn-block">Đăng nhập</button>
                        </form>
                    </div>
                </div>
            </div>
            <!--Start Back To Top Button-->
            <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
            <!--End Back To Top Button-->
        </div>
        <!--wrapper-->
        <!-- Bootstrap core JavaScript-->
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">
        <script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
        <?= \System\Libraries\Render::renderAsset('footer', 'backend') ?>
    </body>
</html>