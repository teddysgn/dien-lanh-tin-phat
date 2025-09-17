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
         <?= $settings['name']; ?> | Admin | <?= $title; ?>
      </title>
      <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
      <link href="/public/assets/backend/icons.css" rel="stylesheet" type="text/css"/>

      <?= \System\Libraries\Render::renderAsset('head', 'backend') ?>
   </head>
    <body class="bg-theme" style="background-image: url(<?= option('upload_folder'); ?>bg-themes/1.png);">
        <!-- Start wrapper-->
        <div id="wrapper">
            <!--Start sidebar-wrapper-->
            <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
                <div class="brand-logo">
                    <a href="<?= base_url(); ?>">
                        <img src="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>" class="logo-icon" alt="logo icon">
                        <h5 class="logo-text"><?= $settings['name']; ?></h5>
                    </a>
                </div>
                <ul class="sidebar-menu do-nicescrol">
                   <li>
                     <a href="<?= auth_url('category')?>">
                       <i class="zmdi zmdi-collection-bookmark"></i> <span>Loại đào tạo</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('course')?>">
                       <i class="zmdi zmdi-book"></i> <span>Khóa học</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('term')?>">
                       <i class="zmdi zmdi-layers"></i> <span>Loại bài viết</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('blog')?>">
                       <i class="zmdi zmdi-library"></i> <span>Bài viết</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('group')?>">
                       <i class="zmdi zmdi-accounts"></i> <span>Nhóm người dùng</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('user')?>">
                       <i class="zmdi zmdi-account"></i> <span>Người dùng</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('question')?>">
                       <i class="zmdi zmdi-toys"></i> <span>Câu hỏi</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('booking')?>">
                       <i class="zmdi zmdi-notifications-active"></i> <span>Đặt lịch</span>
                        <?php if($readCount > 0):?>
                            <small class="badge float-right badge-light">Mới</small>
                        <?php endif; ?>
                     </a>
                   </li>
                   
                   <li>
                     <a href="<?= auth_url('teacher')?>">
                       <i class="zmdi zmdi-account-box-o"></i> <span>Giảng viên</span>
                     </a>
                   </li>
                   
                   <li>
                     <a href="<?= auth_url('student')?>">
                       <i class="zmdi zmdi-face"></i> <span>Học viên</span>
                     </a>
                   </li>
                   
                   <li>
                     <a href="<?= auth_url('review')?>">
                       <i class="zmdi zmdi-mood"></i> <span>Đánh giá</span>
                       <?php if($readReview > 0):?>
                            <small class="badge float-right badge-light">Mới</small>
                        <?php endif; ?>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('settings')?>">
                       <i class="zmdi zmdi-settings"></i> <span>Cài đặt</span>
                     </a>
                   </li>
             
             
                    <li>
                    <a href="<?= auth_url('user/logout')?>">
                       <i class="zmdi zmdi-long-arrow-return"></i> <span>Đăng xuất</span>
                     </a>
                   </li>
                 </ul>
            </div>
            <!--End sidebar-wrapper-->
            <!--Start topbar header-->
           <header class="topbar-nav">
                <nav class="navbar navbar-expand fixed-top">
                    <ul class="navbar-nav mr-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link toggle-menu" href="javascript:void();">
                            <i class="icon-menu menu-icon"></i>
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav align-items-center right-nav-link">
                        <li class="nav-item dropdown-lg">
                            <a href="<?= auth_url($slug . '/form/0')?>" class="btn btn-success px-3">Thêm mới</a>
                        </li>
                        <li class="nav-item">
                           <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#">
                             <span class="user-profile"><img src="<?= option('upload_folder')?>user/<?= $user['avatar'] ?? 'default.jpg'?>" class="img-circle" alt="user avatar"></span>
                           </a>
                           <ul class="dropdown-menu dropdown-menu-right">
                            <li class="dropdown-item user-details">
                             <a href="javaScript:void();">
                                <div class="media">
                                  <div class="avatar"><img class="align-self-start mr-3" src="<?= option('upload_folder')?>user/<?= $user['avatar'] ?? 'default.jpg'?>" alt="user avatar"></div>
                                 <div class="media-body">
                                 <h6 class="mt-2 user-title"><?= $user['fullname']?></h6>
                                 <p class="user-subtitle"><?= $user['email']?></p>
                                 </div>
                                </div>
                               </a>
                             </li>
                             <li class="dropdown-divider"></li>
                             <li class="dropdown-item"><a href="<?= auth_url('booking'); ?>"><i class="icon-bell mr-2"></i> Đặt lịch</a></li>
                             <li class="dropdown-divider"></li>
                             <li class="dropdown-item"><a href="<?= auth_url('account'); ?>"><i class="icon-user mr-2"></i> Tài khoản</a></li>
                             <li class="dropdown-divider"></li>
                             <li class="dropdown-item"><a href="<?= auth_url('settings'); ?>"><i class="icon-settings mr-2"></i> Cài đặt</a></li>
                             <li class="dropdown-divider"></li>
                             <li class="dropdown-item"><a href="<?= auth_url('user/logout'); ?>"><i class="icon-power mr-2"></i> Đăng xuất</a></li>
                           </ul>
                         </li>
                    </ul>
                </nav>
            </header> 
            <!--End topbar header-->
            <div class="clearfix"></div>
            <div class="content-wrapper">
                <div class="container-fluid">
                    <form method="POST" action="<?= auth_url('account'); ?>" enctype="multipart/form-data" id="main-form">
                        <div class="row mt-3">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title">Thông tin quản trị viên</div>
                                        <div class="mb-3"></div>
                                        <?php if (Session::has_flash('success')):?>
                                        <div class="alert alert-success alert-dismissible" role="alert">
                                            <button type="button" class="close" data-dismiss="alert">×</button>
                                            <div class="alert-success">
                                                <i class="icon-success"></i>
                                            </div>
                                            <div class="alert-message">
                                                <span><?= Session::flash('success') ?></span>
                                            </div>
                                        </div>
                                        <?php endif;?>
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
                                        <hr>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="username">Username (*)</label>
                                                    <input type="text" name="username" class="form-control validate" id="username" placeholder="Username" value="<?= $user['username']; ?>" data-error="#username-error" data-msg="Vui lòng nhập username.">
                                                    <small class="text-danger" id="username-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email">Email (*)</label>
                                                    <input type="email" name="email" class="form-control validate" id="email" placeholder="Email" value="<?= $user['email']; ?>" data-error="#email-error" data-msg="Vui lòng nhập email.">
                                                    <small class="text-danger" id="email-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="fullname">Họ tên (*)</label>
                                                    <input type="text" name="fullname" class="form-control validate" id="fullname" placeholder="Họ tên" value="<?= $user['fullname'] ?>" data-error="#fullname-error" data-msg="Vui lòng nhập họ và tên.">
                                                    <small class="text-danger" id="fullname-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="birthday">Ngày sinh - mm/dd/yyy</label>
                                                    <input type="date" name="birthday" class="form-control" id="birthday" placeholder="Ngày sinh" value="<?= $user['birthday']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="phone">Số điện thoại</label>
                                                    <input type="number" name="phone" class="form-control" id="phone" placeholder="Số điện thoại" value="<?= $user['phone']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="address">Địa chỉ</label>
                                                    <textarea rows="8" style="max-height: 200px; height: fit-content" cols="120" id="address"
                                                        name="address" class="form-control" placeholder="Địa chỉ"><?= $user['address']; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="current_password">Mật khẩu hiện tại (*)</label>
                                                    <input type="password" name="current_password" class="form-control validate" id="current_password" placeholder="Mật khẩu hiện tại" data-error="#current-error" data-msg="Vui lòng nhập mật khẩu hiện tại.">
                                                    <small class="text-danger" id="current-error"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title">Thay đổi mật khẩu</div>
                                        <div class="mb-3"></div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="avatar">Avatar (*)</label>
                                                    <input type="file" name="avatar" class="form-control" id="avatar">
                                                    <?php if($user['avatar'] != ''):?>
                                                    <img id="display_avatar" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder'); ?>user/<?= $user['avatar']?>">
                                                    <?php else: ?>
                                                    <img id="display_avatar" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder') . 'user/default.jpg'; ?>" alt="default">
                                                    <?php endif;?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                                <input type="hidden" name="id" value="<?= $id; ?>">
                                                <input type="hidden" name="hidden_picture" value="<?= $user['avatar']; ?>">
                                                <input type="hidden" name="type" value="info">
                                                <button type="submit" class="btn btn-light px-5">Lưu</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <!--End Row-->
                    </form>
                    <form method="POST" action="<?= auth_url('account'); ?>" enctype="multipart/form-data" id="password-form">
                        <div class="row mt-3">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="current_password">Mật khẩu hiện tại (*)</label>
                                                    <input type="password" name="current_password" class="form-control validate" id="current_password" placeholder="Mật khẩu hiện tại" data-error="#current_password-error" data-msg="Vui lòng nhập mật khẩu hiện tại.">
                                                    <small class="text-danger" id="current_password-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="password">Mật khẩu mới (*)</label>
                                                    <input type="password" name="password" class="form-control validate" id="password" placeholder="Mật khẩu mới" data-error="#password-error" data-msg="Vui lòng nhập mật khẩu hiện tại.">
                                                    <small class="text-danger" id="password-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="confirm_password">Nhập lại mật khẩu (*)</label>
                                                    <input type="password" name="confirm_password" class="form-control validate" id="confirm_password" placeholder="Nhập lại mật khẩu" data-error="#confirm_password-error" data-msg="Vui lòng nhập mật khẩu hiện tại.">
                                                    <small class="text-danger" id="confirm_password-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                                    <input type="hidden" name="id" value="<?= $id; ?>">
                                                    <input type="hidden" name="type" value="password">
                                                    <button type="submit" class="btn btn-light px-5">Lưu</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!--start overlay-->
                    <div class="overlay toggle-menu"></div>
                    <!--end overlay-->
                </div>
                <!-- End container-fluid-->
            </div>
            <!--Start Back To Top Button-->
            <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
            <!--End Back To Top Button-->
            <!--Start footer-->
            <footer class="footer">
                <div class="container">
                    <div class="text-center">
                        <?= $settings['copyright']; ?>
                    </div>
                </div>
            </footer>
            <!--End footer-->
        </div>
        <!--End wrapper-->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">
        <script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
        <?= \System\Libraries\Render::renderAsset('footer', 'backend') ?>
        <script>
            const picture = document.querySelector("#avatar");
            var upload_image = "";
            
            picture.addEventListener("change", function () {
                const reader = new FileReader();
                reader.addEventListener("load", () => {
                    upload_image = reader.result;
                    document.querySelector("#display_avatar").src = `${upload_image}`;
                });
                reader.readAsDataURL(this.files[0]);
            });
        </script>
    </body>
</html>